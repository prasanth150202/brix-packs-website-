<?php
/**
 * POST api/checklist.php: "Send me the checklist" on the tutorial page.
 * Checks the email, then adds it to the BRIX Google Sheet (Source "Top-funnel checklist") through
 * the Apps Script web app in config.php (sheet_url). The page's script asks for JSON; without
 * JavaScript, the visitor is sent back to the page with the result.
 */
declare(strict_types=1);

define('BRIX_TF', true);
require dirname(__DIR__) . '/includes/bootstrap.php';

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
$json = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');

function reply(bool $ok, string $code, string $message, int $status, bool $json): never
{
    if ($json) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'code' => $code, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $result = $ok ? 'sent' : ($code === 'invalid' ? 'invalid' : 'error');
    header('Location: ../?checklist=' . $result . '#checklist', true, 303);
    exit;
}

$busyMessage = 'We could not save your email just now. Please try again in a minute.';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    reply(false, 'method', 'Method not allowed.', 405, true);
}

// Only this site's own page may send here.
$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
if ($origin !== '') {
    $o = parse_url($origin);
    $host = ($o['host'] ?? '') . (isset($o['port']) ? ':' . $o['port'] : '');
    if (strcasecmp($host, (string) ($_SERVER['HTTP_HOST'] ?? '')) !== 0) {
        reply(false, 'origin', 'This request was blocked.', 403, $json);
    }
}

tf_session();
$token = $_POST['_token'] ?? '';
$known = $_SESSION['tf_csrf'] ?? '';
if (!is_string($token) || !is_string($known) || $known === '' || !hash_equals($known, $token)) {
    reply(false, 'expired', 'This page has been open a while. Please refresh it and try again.', 403, $json);
}

// Bots fill in the hidden field, or send within a moment of the page loading: thank them and keep nothing.
// The field is named bot_check and not shown at all, so a browser's autofill never fills it in for a real visitor.
$shownAt = (int) ($_SESSION['tf_shown_at'] ?? 0);
$bot = trim((string) ($_POST['bot_check'] ?? '')) !== '' ? 'the hidden field was filled in'
    : ($shownAt === 0 ? 'the page was not loaded first' : (time() - $shownAt < 2 ? 'it came within 2 seconds of the page loading' : ''));
if ($bot !== '') {
    error_log('[brix-top-funnel] checklist: not sent to the sheet, it looked like a bot: ' . $bot);
    reply(true, 'ok', 'Thanks.', 200, $json);
}

// At most 5 tries per visitor in 10 minutes.
$now = time();
$tries = array_values(array_filter((array) ($_SESSION['tf_tries'] ?? []), fn($t) => is_int($t) && $t > $now - 600));
if (count($tries) >= 5) {
    reply(false, 'rate_limited', 'Too many tries. Please wait a few minutes and try again.', 429, $json);
}
$tries[] = $now;
$_SESSION['tf_tries'] = $tries;
$sessionId = session_id();
session_write_close(); // Google takes a few seconds; don't hold the visitor's session meanwhile.

$email = strtolower(trim((string) ($_POST['email'] ?? '')));
if ($email === '' || strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false || !preg_match('/@[^@]+\.[a-z]{2,}$/i', $email)) {
    reply(false, 'invalid', 'Please enter a valid email, like you@yourstore.com.', 422, $json);
}

$url = (string) tf_config('sheet_url', '');
if ($url === '' || !function_exists('curl_init')) {
    error_log('[brix-top-funnel] checklist: ' . ($url === '' ? 'sheet_url is empty in config.php' : 'the PHP curl extension is not enabled'));
    reply(false, 'server', $busyMessage, 503, $json);
}

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        'kind'   => 'checklist',
        // The same visitor sending the same email again within a few hours is saved once.
        'id'     => 'tf-' . substr(hash('sha256', $sessionId . '|' . $email), 0, 24),
        'email'  => $email,
        'source' => 'Top-funnel checklist',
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
    reply(true, 'ok', 'Thanks. The BRIX team will email the checklist to ' . $email . '.', 200, $json);
}

// The email itself is not logged.
error_log('[brix-top-funnel] checklist: the sheet did not save it: ' . trim($error !== '' ? $error : 'HTTP ' . $status . ' ' . (is_array($answer) ? (string) ($answer['error'] ?? '') : 'not JSON')));
reply(false, 'server', $busyMessage, 502, $json);
