<?php
/**
 * Demo-booking leads: validation and storage in brix_aov_leads (PDO, prepared statements).
 */
declare(strict_types=1);

if (!defined('BRIX_APP')) {
    http_response_code(404);
    exit;
}

/** Used only when BLOCK_FREE_EMAIL=true. */
function lead_free_email_domains(): array
{
    return [
        'gmail.com', 'googlemail.com', 'yahoo.com', 'yahoo.co.in', 'yahoo.co.uk', 'ymail.com',
        'hotmail.com', 'outlook.com', 'live.com', 'msn.com', 'icloud.com', 'me.com', 'mac.com',
        'aol.com', 'proton.me', 'protonmail.com', 'gmx.com', 'gmx.net', 'mail.com', 'yandex.com',
        'rediffmail.com', 'zohomail.com',
    ];
}

/**
 * Validate the demo form (name, email, phone, website URL).
 * Returns [array $clean, array $errors] keyed by field.
 */
function lead_validate(array $input): array
{
    $clean = [];
    $errors = [];

    // Full name: letters (any language), spaces, apostrophes, dots and hyphens.
    $name = clean_line($input['full_name'] ?? '', 200);
    if ($name === '') {
        $errors['full_name'] = 'Enter your full name.';
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
        $errors['full_name'] = 'Your name should be between 2 and 120 characters.';
    } elseif (!preg_match("/^[\p{L}\p{M}][\p{L}\p{M} .'’\-]*$/u", $name)) {
        $errors['full_name'] = 'Use letters only in your name.';
    }
    $clean['full_name'] = $name;

    // Email.
    $email = strtolower(clean_line($input['email'] ?? '', 254));
    if ($email === '') {
        $errors['email'] = 'Enter your email.';
    } elseif (mb_strlen($email) > 190 || filter_var($email, FILTER_VALIDATE_EMAIL) === false
        || !preg_match('/@[^@]+\.[a-z]{2,}$/i', $email)) {
        $errors['email'] = 'Enter a valid email address, like you@yourstore.com.';
    } elseif (config('block_free_email') && in_array(substr(strrchr($email, '@'), 1), lead_free_email_domains(), true)) {
        $errors['email'] = 'Please use your work email (not Gmail, Outlook and similar).';
    }
    $clean['email'] = $email;

    // Phone (required unless PHONE_REQUIRED=false).
    $phone = clean_line($input['phone'] ?? '', 40);
    if ($phone === '') {
        if (config('phone_required', true)) {
            $errors['phone'] = 'Enter your phone number.';
        }
    } else {
        $digits = preg_replace('/\D/', '', $phone) ?? '';
        if (!preg_match('/^\+?[0-9\s().\-]{7,24}$/', $phone) || strlen($digits) < 7 || strlen($digits) > 15) {
            $errors['phone'] = 'Enter a valid phone number, with country code.';
        }
    }
    $clean['phone'] = $phone === '' ? null : $phone;

    // Website URL: "brand.com", "https://brand.com" or "brand.myshopify.com".
    $storeUrl = lead_normalize_store_url((string) clean_line($input['store_url'] ?? '', 300));
    if (trim((string) ($input['store_url'] ?? '')) === '') {
        $errors['store_url'] = 'Enter your website URL.';
    } elseif ($storeUrl === null) {
        $errors['store_url'] = 'Enter a valid website URL, like yourstore.com.';
    }
    $clean['store_url'] = $storeUrl ?? '';

    return [$clean, $errors];
}

/** Returns "https://host[/path]" or null when the value isn't a usable web address. */
function lead_normalize_store_url(string $value): ?string
{
    $value = trim($value);
    if ($value === '' || strlen($value) > 255 || preg_match('/\s/', $value)) {
        return null;
    }
    if (!preg_match('#^[a-z][a-z0-9+.\-]*://#i', $value)) {
        $value = 'https://' . $value;
    }
    $parts = parse_url($value);
    if ($parts === false || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
        return null;
    }
    $scheme = strtolower($parts['scheme'] ?? '');
    if (!in_array($scheme, ['http', 'https'], true)) {
        return null;
    }
    $host = strtolower(rtrim($parts['host'], '.'));
    // Hostname with at least one dot and a real TLD; IDNs arrive as punycode (xn--).
    if (!preg_match('/^(?=.{4,253}$)([a-z0-9](?:[a-z0-9\-]{0,61}[a-z0-9])?\.)+(?:[a-z]{2,63}|xn--[a-z0-9\-]{2,59})$/', $host)) {
        return null;
    }
    $path = isset($parts['path']) ? rtrim($parts['path'], '/') : '';
    if ($path !== '' && !preg_match('#^/[A-Za-z0-9/_\-.~%]*$#', $path)) {
        $path = '';
    }
    return 'https://' . $host . $path;
}

/** Display name for the store in the results message, e.g. "brand.com". */
function lead_store_host(string $storeUrl): string
{
    $host = (string) parse_url($storeUrl, PHP_URL_HOST);
    return preg_replace('/^www\./', '', $host) ?? $host;
}

function lead_first_name(string $fullName): string
{
    $first = preg_split('/\s+/u', trim($fullName))[0] ?? '';
    return mb_substr($first, 0, 40);
}

/** UTM tags and landing referrer sent by the page; all optional and length-limited. */
function lead_meta(array $input): array
{
    $meta = [];
    foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $k) {
        $v = clean_line($input[$k] ?? '', 100);
        $meta[$k] = $v === '' ? null : $v;
    }
    $ref = clean_line($input['referrer'] ?? '', 255);
    $meta['referrer'] = ($ref !== '' && filter_var($ref, FILTER_VALIDATE_URL)) ? $ref : null;
    $ua = clean_line($_SERVER['HTTP_USER_AGENT'] ?? '', 255);
    $meta['user_agent'] = $ua === '' ? null : $ua;
    $meta['ip_hash'] = client_ip_hash();
    return $meta;
}

/** Number of lead rows written from this visitor's IP in the last hour. */
function lead_recent_count_for_ip(string $ipHash): int
{
    $stmt = db()->prepare(
        'SELECT COUNT(*) FROM brix_aov_leads
          WHERE ip_hash = :ip AND updated_at >= (UTC_TIMESTAMP() - INTERVAL 1 HOUR)'
    );
    $stmt->execute([':ip' => $ipHash]);
    return (int) $stmt->fetchColumn();
}

/**
 * Copy a saved lead to the BRIX Google Sheet (the one the website's "Book a demo" form fills),
 * through its Apps Script web app (SHEET_URL in .env). Returns true when Google confirms it.
 * Never throws: the lead is already in MySQL, so a failure here is only logged.
 * The id is the MySQL row id, so a re-booking a few hours later does not add a second row.
 */
function lead_send_to_sheet(array $lead, int $id): bool
{
    $url = (string) config('sheet_url', '');
    if ($url === '') {
        return false;
    }
    if (!function_exists('curl_init')) {
        error_log('[brix-aov] sheet: the PHP curl extension is not enabled, lead ' . $id . ' was not sent');
        return false;
    }
    try {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query([
                'id'     => 'calc-' . $id,
                'name'   => $lead['full_name'],
                'phone'  => (string) ($lead['phone'] ?? ''),
                'email'  => $lead['email'],
                'site'   => $lead['store_url'],
                'source' => 'AOV calculator',
            ]),
            CURLOPT_RETURNTRANSFER => true,
            // Apps Script answers a POST with a redirect to the reply, which is read with a GET.
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS | CURLPROTO_HTTP,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS | CURLPROTO_HTTP,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => 12,
        ]);
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        unset($ch); // curl_close() does nothing since PHP 8.0 and is deprecated in 8.5.

        $reply = is_string($body) ? json_decode($body, true) : null;
        if (is_array($reply) && ($reply['ok'] ?? false) === true) {
            return true;
        }
        $why = $error !== '' ? $error : ('HTTP ' . $status . ' ' . (is_array($reply) ? (string) ($reply['error'] ?? '') : 'not JSON'));
        error_log('[brix-aov] sheet: lead ' . $id . ' was not added: ' . trim($why));
    } catch (Throwable $e) {
        error_log('[brix-aov] sheet: lead ' . $id . ' was not added: ' . $e->getMessage());
    }
    return false;
}

/**
 * Run lead_send_to_sheet() once the reply has gone to the visitor, so they never wait the
 * few seconds Google takes. The session is saved first, so their next request isn't held up.
 */
function lead_send_to_sheet_later(array $lead, int $id): void
{
    if ((string) config('sheet_url', '') === '') {
        return;
    }
    ignore_user_abort(true);
    register_shutdown_function(static function () use ($lead, $id): void {
        session_write_close();
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request(); // PHP-FPM
        } elseif (function_exists('litespeed_finish_request')) {
            litespeed_finish_request(); // LiteSpeed hosting
        } else {
            // Apache module: json_response() sent Content-Length, so the reply is complete once flushed.
            while (ob_get_level() > 0) {
                ob_end_flush();
            }
            flush();
        }
        lead_send_to_sheet($lead, $id);
    });
}

/**
 * Save a lead. A second booking from the same email inside the duplicate window
 * updates that row (latest numbers, submission_count + 1) instead of adding a new one.
 * Returns ['id' => int, 'duplicate' => bool].
 */
function lead_save(array $lead, array $calc, array $results, array $meta): array
{
    $pdo = db();
    $hours = max(1, (int) config('duplicate_window_hours', 24));

    $values = [
        ':full_name'        => $lead['full_name'],
        ':store_url'        => $lead['store_url'],
        ':phone'            => $lead['phone'],
        ':currency'         => $calc['currency'],
        ':total_revenue'    => $calc['total_revenue'],
        ':number_of_orders' => $calc['number_of_orders'],
        ':monthly_visitors' => $calc['monthly_visitors'],
        ':conversion_rate'  => $calc['conversion_rate'],
        ':current_aov'      => $calc['current_aov'],
        ':aov_increase'     => $calc['aov_increase_percentage'],
        ':new_aov'          => $results['new_aov'],
        ':monthly_orders_est' => $results['monthly_orders'],
        ':extra_monthly'    => $results['extra_monthly'],
        ':extra_yearly'     => $results['extra_yearly'],
        ':ip_hash'          => $meta['ip_hash'],
        ':user_agent'       => $meta['user_agent'],
    ];

    $pdo->beginTransaction();
    try {
        $find = $pdo->prepare(
            'SELECT id FROM brix_aov_leads
              WHERE email = :email AND created_at >= (UTC_TIMESTAMP() - INTERVAL ' . $hours . ' HOUR)
              ORDER BY id DESC LIMIT 1 FOR UPDATE'
        );
        $find->execute([':email' => $lead['email']]);
        $existingId = $find->fetchColumn();

        if ($existingId !== false) {
            $update = $pdo->prepare(
                'UPDATE brix_aov_leads SET
                    full_name = :full_name, store_url = :store_url,
                    phone = COALESCE(:phone, phone), currency = :currency,
                    total_revenue = :total_revenue, number_of_orders = :number_of_orders,
                    monthly_visitors = :monthly_visitors, conversion_rate = :conversion_rate,
                    current_aov = :current_aov, aov_increase_percentage = :aov_increase,
                    estimated_new_aov = :new_aov, estimated_monthly_orders = :monthly_orders_est,
                    estimated_extra_monthly = :extra_monthly, estimated_extra_yearly = :extra_yearly,
                    ip_hash = :ip_hash, user_agent = :user_agent,
                    submission_count = submission_count + 1, updated_at = UTC_TIMESTAMP()
                  WHERE id = :id'
            );
            $update->execute($values + [':id' => (int) $existingId]);
            $pdo->commit();
            return ['id' => (int) $existingId, 'duplicate' => true];
        }

        $insert = $pdo->prepare(
            'INSERT INTO brix_aov_leads (
                full_name, email, store_url, phone, currency,
                total_revenue, number_of_orders, monthly_visitors, conversion_rate,
                current_aov, aov_increase_percentage,
                estimated_new_aov, estimated_monthly_orders, estimated_extra_monthly, estimated_extra_yearly,
                utm_source, utm_medium, utm_campaign, utm_term, utm_content, referrer,
                ip_hash, user_agent, created_at, updated_at
            ) VALUES (
                :full_name, :email, :store_url, :phone, :currency,
                :total_revenue, :number_of_orders, :monthly_visitors, :conversion_rate,
                :current_aov, :aov_increase,
                :new_aov, :monthly_orders_est, :extra_monthly, :extra_yearly,
                :utm_source, :utm_medium, :utm_campaign, :utm_term, :utm_content, :referrer,
                :ip_hash, :user_agent, UTC_TIMESTAMP(), UTC_TIMESTAMP()
            )'
        );
        $insert->execute($values + [
            ':email'        => $lead['email'],
            ':utm_source'   => $meta['utm_source'],
            ':utm_medium'   => $meta['utm_medium'],
            ':utm_campaign' => $meta['utm_campaign'],
            ':utm_term'     => $meta['utm_term'],
            ':utm_content'  => $meta['utm_content'],
            ':referrer'     => $meta['referrer'],
        ]);
        $id = (int) $pdo->lastInsertId();
        $pdo->commit();
        return ['id' => $id, 'duplicate' => false];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
