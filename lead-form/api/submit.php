<?php
/**
 * POST api/submit.php: the lead form (/lead-form).
 * Checks the details, then adds them to the BRIX Google Sheet with Source "Lead form", through the
 * Apps Script web app in config.php (sheet_url).
 * The page's script asks for JSON; without JavaScript, the visitor is sent back to the page with the result.
 */
declare(strict_types=1);

define('BRIX_LF', true);
require dirname(__DIR__) . '/includes/bootstrap.php';

$c = require LF_ROOT . '/includes/content.php';
$f = $c['form'];

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
$json = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');

/** $code is 'ok', a field name (name, phone, email, site) or another reason. */
function reply(bool $ok, string $code, string $message, int $status, bool $json): never
{
    if ($json) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'code' => $code, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $result = $ok ? 'sent' : (in_array($code, ['name', 'phone', 'email', 'site'], true) ? $code : 'error');
    header('Location: ' . LF_WEB . '?lead=' . $result . '#leadForm', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    reply(false, 'method', 'Method not allowed.', 405, true);
}

// Only this site's own pages may send here.
$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
if ($origin !== '') {
    $o = parse_url($origin);
    $host = ($o['host'] ?? '') . (isset($o['port']) ? ':' . $o['port'] : '');
    if (strcasecmp($host, (string) ($_SERVER['HTTP_HOST'] ?? '')) !== 0) {
        reply(false, 'origin', 'This request was blocked.', 403, $json);
    }
}

lf_session();
$token = $_POST['_token'] ?? '';
$known = $_SESSION['lf_csrf'] ?? '';
if (!is_string($token) || !is_string($known) || $known === '' || !hash_equals($known, $token)) {
    reply(false, 'expired', 'This page has been open a while. Please refresh it and try again.', 403, $json);
}

// Bots fill in the hidden field, or send within a moment of the page loading: thank them and keep nothing.
// The field is named bot_check and not shown at all, so a browser's autofill never fills it in for a real visitor.
$shownAt = (int) ($_SESSION['lf_shown_at'] ?? 0);
$bot = trim((string) ($_POST['bot_check'] ?? '')) !== '' ? 'the hidden field was filled in'
    : ($shownAt === 0 ? 'the page was not loaded first' : (time() - $shownAt < 2 ? 'it came within 2 seconds of the page loading' : ''));
if ($bot !== '') {
    error_log('[brix-lead-form] not sent to the sheet, it looked like a bot: ' . $bot);
    reply(true, 'ok', $f['done_text'], 200, $json);
}

// At most 5 tries per visitor in 10 minutes.
$now = time();
$tries = array_values(array_filter((array) ($_SESSION['lf_tries'] ?? []), fn($t) => is_int($t) && $t > $now - 600));
if (count($tries) >= 5) {
    reply(false, 'rate_limited', 'Too many tries. Please wait a few minutes and try again.', 429, $json);
}
$tries[] = $now;
$_SESSION['lf_tries'] = $tries;
$sessionId = session_id();
session_write_close(); // Google takes a few seconds; don't hold the visitor's session meanwhile.

$lead = lead_read($_POST);
$problem = lead_problem($lead);
if ($problem !== '') {
    reply(false, $problem, $f['errors'][$problem], 422, $json);
}

$url = (string) lf_config('sheet_url', '');
if ($url === '' || !function_exists('curl_init')) {
    error_log('[brix-lead-form] ' . ($url === '' ? 'sheet_url is empty in config.php' : 'the PHP curl extension is not enabled'));
    reply(false, 'server', $f['error'], 503, $json);
}

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        // The same visitor sending the same email again within a few hours is saved once.
        'id'     => 'lf-' . substr(hash('sha256', $sessionId . '|' . $lead['email']), 0, 24),
        'name'   => $lead['name'],
        'phone'  => $lead['phone'],
        'email'  => $lead['email'],
        'site'   => $lead['site'],
        'source' => 'Lead form',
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
    error_log('[brix-lead-form] sent to the sheet: Google answered ok');
    reply(true, 'ok', $f['done_text'], 200, $json);
}

// The visitor's details are not logged.
error_log('[brix-lead-form] the sheet did not save it: ' . trim($error !== '' ? $error : 'HTTP ' . $status . ' ' . (is_array($answer) ? (string) ($answer['error'] ?? '') : 'not JSON')));
reply(false, 'server', $f['error'], 502, $json);
