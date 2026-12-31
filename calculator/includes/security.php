<?php
/**
 * Session, CSRF, origin checks, throttling and security headers.
 */
declare(strict_types=1);

if (!defined('BRIX_APP')) {
    http_response_code(404);
    exit;
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.gc_maxlifetime', '7200');
    session_name('brix_aov');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://www.googletagmanager.com https://*.clarity.ms 'nonce-" . csp_nonce() . "'; "
        . "style-src 'self' 'unsafe-inline'; img-src 'self' data: https://*.clarity.ms https://c.bing.com https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com; font-src 'self'; connect-src 'self' https://*.clarity.ms https://c.bing.com https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com; "
        . "object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
    if (is_https()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['brix_csrf']) || !is_string($_SESSION['brix_csrf'])) {
        $_SESSION['brix_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['brix_csrf'];
}

function csrf_valid(?string $token): bool
{
    $known = $_SESSION['brix_csrf'] ?? '';
    return is_string($known) && $known !== '' && is_string($token) && hash_equals($known, $token);
}

/** The token sent by calculator.js in the X-CSRF-Token header (or the body as a fallback). */
function request_csrf_token(array $body): ?string
{
    $header = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (is_string($header) && $header !== '') {
        return $header;
    }
    return isset($body['_token']) && is_string($body['_token']) ? $body['_token'] : null;
}

/**
 * Reject cross-site requests: when the browser sends Origin (all modern ones do
 * for POST fetches), its host must match the host the page was served from.
 */
function same_origin_request(): bool
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin === '') {
        return true; // Older browsers and same-origin GETs; CSRF token still applies.
    }
    $originHost = parse_url($origin, PHP_URL_HOST);
    $originPort = parse_url($origin, PHP_URL_PORT);
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $expected = $originHost . ($originPort ? ':' . $originPort : '');
    return is_string($originHost) && strcasecmp($expected, $host) === 0;
}

/* ---------- Visitors and throttling ---------- */

function client_ip(): string
{
    // Only REMOTE_ADDR is trusted; X-Forwarded-For can be forged by anyone.
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

/** HMAC of the IP, so raw IP addresses are never stored. */
function client_ip_hash(): string
{
    $secret = (string) config('secret', '');
    if ($secret === '') {
        $secret = hash('sha256', BRIX_ROOT . '|' . (string) env('DB_NAME', ''));
    }
    return hash_hmac('sha256', client_ip(), $secret);
}

/**
 * Session-based sliding-window limit. Returns false when the bucket is full.
 * The session is locked per request, so parallel requests are counted in order.
 */
function throttle(string $bucket, int $max, int $windowSeconds): bool
{
    $now = time();
    $hits = array_values(array_filter(
        (array) ($_SESSION['brix_throttle'][$bucket] ?? []),
        fn($t) => is_int($t) && $t > $now - $windowSeconds
    ));
    if (count($hits) >= $max) {
        $_SESSION['brix_throttle'][$bucket] = $hits;
        return false;
    }
    $hits[] = $now;
    $_SESSION['brix_throttle'][$bucket] = $hits;
    return true;
}

/** Shared guard for the JSON endpoints: POST only, same origin, valid JSON, valid CSRF token. */
function api_guard(): array
{
    header('Cache-Control: no-store, max-age=0');

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        header('Allow: POST');
        json_response(['ok' => false, 'code' => 'method', 'message' => 'Method not allowed.'], 405);
    }
    if (!same_origin_request()) {
        json_response(['ok' => false, 'code' => 'origin', 'message' => 'This request was blocked.'], 403);
    }
    $body = read_json_body();
    if ($body === null) {
        json_response(['ok' => false, 'code' => 'bad_request', 'message' => 'We could not read that request. Please refresh the page and try again.'], 400);
    }
    if (!csrf_valid(request_csrf_token($body))) {
        // The response is only readable by our own page (no CORS), so handing a fresh
        // token back lets an expired tab retry once without opening a CSRF hole.
        json_response([
            'ok'      => false,
            'code'    => 'csrf',
            'csrf'    => csrf_token(),
            'message' => 'Your session timed out. Please try again.',
        ], 419);
    }
    return $body;
}
