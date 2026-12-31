<?php
/**
 * Loaded first by index.php and api/checklist.php: settings, helpers, session and security headers.
 */
declare(strict_types=1);

if (!defined('BRIX_TF')) {
    http_response_code(404);
    exit;
}

define('TF_ROOT', dirname(__DIR__));

$GLOBALS['tf_config'] = require TF_ROOT . '/config.php';

// Never show PHP errors to visitors; they go to the server's error log.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

/** A value from config.php. */
function tf_config(string $key, mixed $default = null): mixed
{
    return $GLOBALS['tf_config'][$key] ?? $default;
}

/** Escape for HTML text and attributes. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** A heading from content.php: plain text, except <em>…</em>, which sets words in the slanted serif. */
function rich(string $text): string
{
    return str_replace(['&lt;em&gt;', '&lt;/em&gt;'], ['<em>', '</em>'], e($text));
}

/** Relative address of a file in assets/, with its change time so browsers fetch new versions. */
function asset(string $path): string
{
    $file = TF_ROOT . '/assets/' . $path;
    return 'assets/' . $path . '?v=' . (is_file($file) ? filemtime($file) : '1');
}

/** An icon from the sprite at the top of the page. */
function icon(string $name, string $class = 'i'): string
{
    return '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"/></svg>';
}

/** Target and rel for links that leave the site. */
function ext(string $url): string
{
    return preg_match('#^https?://#i', $url) ? ' target="_blank" rel="noopener"' : '';
}

function money(float $amount): string
{
    return '$' . (fmod($amount, 1.0) === 0.0 ? number_format($amount) : number_format($amount, 2));
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

/** The session holds only the form's security token, the time the page was shown and a send counter. */
function tf_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('brix_tf');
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
    if (empty($_SESSION['tf_csrf']) || !is_string($_SESSION['tf_csrf'])) {
        $_SESSION['tf_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['tf_csrf'];
}

function send_security_headers(): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    // YouTube is allowed only for the video tutorials (thumbnails and the player).
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://www.googletagmanager.com https://*.clarity.ms; style-src 'self' 'unsafe-inline'; "
        . "img-src 'self' data: https://*.clarity.ms https://c.bing.com https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://i.ytimg.com; font-src 'self'; connect-src 'self' https://*.clarity.ms https://c.bing.com https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com; "
        . "frame-src https://www.youtube-nocookie.com; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");
}
