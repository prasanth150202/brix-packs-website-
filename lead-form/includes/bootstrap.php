<?php
/**
 * Shared by index.php and api/submit.php: settings, escaping, the session, security headers and the form's checks.
 */
declare(strict_types=1);

if (!defined('BRIX_LF')) {
    http_response_code(404);
    exit;
}

define('LF_ROOT', dirname(__DIR__));
$GLOBALS['lf_config'] = require LF_ROOT . '/config.php';

// Never show PHP errors to visitors; they go to the server's error log.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// LF_WEB is this folder's web path ("/lead-form/"), worked out from index.php's or api/submit.php's address.
(function (): void {
    $up = static fn(string $p): string => rtrim(str_replace('\\', '/', dirname($p)), '/');
    $dir = $up((string) ($_SERVER['SCRIPT_NAME'] ?? '/lead-form/index.php'));
    if (basename($dir) === 'api') {
        $dir = $up($dir);
    }
    define('LF_WEB', $dir . '/');
})();

/** A value from config.php. */
function lf_config(string $key, mixed $default = null): mixed
{
    return $GLOBALS['lf_config'][$key] ?? $default;
}

/** Escape for HTML text and attributes. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Address of a file in assets/, with its change time so browsers fetch new versions. */
function asset(string $path): string
{
    $file = LF_ROOT . '/assets/' . $path;
    return LF_WEB . 'assets/' . $path . '?v=' . (is_file($file) ? filemtime($file) : '1');
}

/* ---------- the form's checks (assets/js/main.js checks the same way first) ---------- */

/** The visitor's details from a request: each one trimmed, with runs of spaces made one. */
function lead_read(array $src): array
{
    $text = static fn(string $key): string => is_string($src[$key] ?? null) ? trim((string) preg_replace('/\s+/u', ' ', $src[$key])) : '';
    return [
        'name'  => $text('name'),
        'phone' => $text('phone'),
        'email' => strtolower($text('email')),
        'site'  => $text('site'),
    ];
}

/** The first detail that is missing or wrong ('name', 'phone', 'email' or 'site'), or '' when all are right. */
function lead_problem(array $lead): string
{
    ['name' => $name, 'phone' => $phone, 'email' => $email, 'site' => $site] = $lead;
    if ($name === '' || mb_strlen($name) > 100) {
        return 'name';
    }
    if (strlen($phone) > 30 || !preg_match('/^[+()\d\s.\-]{6,30}$/', $phone) || strlen((string) preg_replace('/\D/', '', $phone)) < 6) {
        return 'phone';
    }
    if ($email === '' || strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false || !preg_match('/@[^@]+\.[a-z]{2,}$/i', $email)) {
        return 'email';
    }
    if ($site === '' || strlen($site) > 200 || !preg_match('#^(https?://)?[^\s/.]+(\.[^\s/.]+)+(/\S*)?$#i', $site)) {
        return 'site';
    }
    return '';
}

/* ---------- session and headers ---------- */

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

/** The session holds only the form's security token, the time the page was shown and a send counter. */
function lf_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('brix_lf');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['lf_csrf']) || !is_string($_SESSION['lf_csrf'])) {
        $_SESSION['lf_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['lf_csrf'];
}

function send_security_headers(): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://www.googletagmanager.com https://*.clarity.ms; style-src 'self'; "
        . "img-src 'self' data: https://*.clarity.ms https://c.bing.com https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com; font-src 'self'; connect-src 'self' https://*.clarity.ms https://c.bing.com https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com; object-src 'none'; base-uri 'self'; "
        . "form-action 'self'; frame-ancestors 'self'");
}
