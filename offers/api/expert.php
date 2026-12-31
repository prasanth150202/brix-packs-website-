<?php
/**
 * POST api/expert.php: "Talk to a BRIX expert" on the feature pages.
 * Checks the details, then adds them to the BRIX Google Sheet through the Apps Script web app in
 * config.php (sheet_url). Source says which page it came from ("Feature page /packs"); Setup plan
 * holds the visitor's free setup plan answers and top 3 offers, when they answered it.
 * The page's script asks for JSON; without JavaScript, the visitor is sent back to the page with the result.
 */
declare(strict_types=1);

define('BRIX_OF', true);
require dirname(__DIR__) . '/includes/bootstrap.php';

$c = require OF_ROOT . '/includes/content.php';

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
$json = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
$slug = $_POST['page'] ?? '';
$slug = is_string($slug) && isset($c['offers'][$slug]) ? $slug : (string) array_key_first($c['offers']);
$messages = $c['cta']['form']['errors'];

/** The setup plan answers sent with the form, kept in the address when the visitor is sent back without JavaScript. */
function back_query(?array $set = null): array
{
    static $query = [];
    if ($set !== null) {
        $query = $set;
    }
    return $query;
}
$sent = plan_read($_POST, $c['planner']);
back_query(plan_complete($sent) ? ['types' => $sent['types'], 'buy' => $sent['buy'], 'goal' => $sent['goal']] : []);
$busyMessage = $c['cta']['form']['error'];

/** $code is 'ok', a field name (name, phone, email, site) or another reason. */
function reply(bool $ok, string $code, string $message, int $status, bool $json, string $slug): never
{
    if ($json) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'code' => $code, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $result = $ok ? 'sent' : (in_array($code, ['name', 'phone', 'email', 'site'], true) ? $code : 'error');
    // Sent with setup plan answers: back to the (now unblurred) top 3 offers; otherwise to the form.
    $query = back_query();
    header('Location: ' . page_url($slug) . '?' . http_build_query($query + ['expert' => $result]) . ($ok && $query ? '#setup-plan' : '#talk'), true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    reply(false, 'method', 'Method not allowed.', 405, true, $slug);
}

// Only this site's own pages may send here.
$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
if ($origin !== '') {
    $o = parse_url($origin);
    $host = ($o['host'] ?? '') . (isset($o['port']) ? ':' . $o['port'] : '');
    if (strcasecmp($host, (string) ($_SERVER['HTTP_HOST'] ?? '')) !== 0) {
        reply(false, 'origin', 'This request was blocked.', 403, $json, $slug);
    }
}

of_session();
$token = $_POST['_token'] ?? '';
$known = $_SESSION['of_csrf'] ?? '';
if (!is_string($token) || !is_string($known) || $known === '' || !hash_equals($known, $token)) {
    reply(false, 'expired', 'This page has been open a while. Please refresh it and try again.', 403, $json, $slug);
}

// Bots fill in the hidden field, or send within a moment of the page loading: thank them and keep nothing.
// The field is named bot_check and not shown at all, so a browser's autofill never fills it in for a real visitor.
$shownAt = (int) ($_SESSION['of_shown_at'] ?? 0);
$bot = trim((string) ($_POST['bot_check'] ?? '')) !== '' ? 'the hidden field was filled in'
    : ($shownAt === 0 ? 'the page was not loaded first' : (time() - $shownAt < 2 ? 'it came within 2 seconds of the page loading' : ''));
if ($bot !== '') {
    error_log('[brix-offers] expert: not sent to the sheet, it looked like a bot: ' . $bot);
    reply(true, 'ok', 'Thanks.', 200, $json, $slug);
}

// At most 5 tries per visitor in 10 minutes.
$now = time();
$tries = array_values(array_filter((array) ($_SESSION['of_tries'] ?? []), fn($t) => is_int($t) && $t > $now - 600));
if (count($tries) >= 5) {
    reply(false, 'rate_limited', 'Too many tries. Please wait a few minutes and try again.', 429, $json, $slug);
}
$tries[] = $now;
$_SESSION['of_tries'] = $tries;
$sessionId = session_id();
session_write_close(); // Google takes a few seconds; don't hold the visitor's session meanwhile.

// The same checks as the page's script and the Google Sheet script.
$text = static fn(string $key): string => is_string($_POST[$key] ?? null) ? trim((string) preg_replace('/\s+/u', ' ', $_POST[$key])) : '';
$name = $text('name');
$phone = $text('phone');
$email = strtolower($text('email'));
$site = $text('site');
if ($name === '' || mb_strlen($name) > 100) {
    reply(false, 'name', $messages['name'], 422, $json, $slug);
}
if (strlen($phone) > 30 || !preg_match('/^[+()\d\s.\-]{6,30}$/', $phone) || strlen(preg_replace('/\D/', '', $phone)) < 6) {
    reply(false, 'phone', $messages['phone'], 422, $json, $slug);
}
if ($email === '' || strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false || !preg_match('/@[^@]+\.[a-z]{2,}$/i', $email)) {
    reply(false, 'email', $messages['email'], 422, $json, $slug);
}
if ($site !== '' && (strlen($site) > 200 || !preg_match('#^(https?://)?[^\s/.]+(\.[^\s/.]+)+(/\S*)?$#i', $site))) {
    reply(false, 'site', $messages['site'], 422, $json, $slug);
}

// The free setup plan, worked out again here from the answers (only known options are kept).
$pl = $c['planner'];
$answers = plan_read($_POST, $pl);
$plan = '';
if (plan_complete($answers)) {
    $q = $pl['questions'];
    $plan = 'Sells: ' . implode(', ', array_map(fn($t) => $q['types']['options'][$t], $answers['types']))
        . ' · Shoppers: ' . $q['buy']['options'][$answers['buy']]
        . ' · Free-shipping or gift goal: ' . $q['goal']['options'][$answers['goal']]
        . ' · Top 3: ' . implode(', ', array_map(fn($k) => $pl['catalog'][$k][0], plan_top($answers, $pl)));
}

$url = (string) of_config('sheet_url', '');
if ($url === '' || !function_exists('curl_init')) {
    error_log('[brix-offers] expert: ' . ($url === '' ? 'sheet_url is empty in config.php' : 'the PHP curl extension is not enabled'));
    reply(false, 'server', $busyMessage, 503, $json, $slug);
}

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        // The same visitor sending the same email again within a few hours is saved once.
        'id'     => 'of-' . substr(hash('sha256', $sessionId . '|' . $email), 0, 24),
        'name'   => $name,
        'phone'  => $phone,
        'email'  => $email,
        'site'   => $site,
        'source' => 'Feature page /' . $slug,
        'plan'   => $plan,
    ]),
    CURLOPT_RETURNTRANSFER => true,
    // Apps Script answers a POST with a redirect to the reply, which is read with a GET.
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS      => 3,
    CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS | CURLPROTO_HTTP,
    CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS | CURLPROTO_HTTP,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_TIMEOUT        => 15,
]);
$body = curl_exec($ch);
$status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
$error = curl_error($ch);
unset($ch);

$answer = is_string($body) ? json_decode($body, true) : null;
if (is_array($answer) && ($answer['ok'] ?? false) === true) {
    // Saved: from now on this visitor sees the setup plan's top 3 offers without the blur.
    of_session();
    $_SESSION['of_unlocked'] = true;
    session_write_close();
    reply(true, 'ok', sprintf($c['cta']['form']['done_text'], $email), 200, $json, $slug);
}

// The visitor's details are not logged.
error_log('[brix-offers] expert: the sheet did not save it: ' . trim($error !== '' ? $error : 'HTTP ' . $status . ' ' . (is_array($answer) ? (string) ($answer['error'] ?? '') : 'not JSON')));
reply(false, 'server', $busyMessage, 502, $json, $slug);
