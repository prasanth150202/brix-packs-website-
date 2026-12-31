<?php
/**
 * Loaded first by index.php and api/expert.php: settings, web paths, helpers, the free setup plan,
 * session and security headers.
 */
declare(strict_types=1);

if (!defined('BRIX_OF')) {
    http_response_code(404);
    exit;
}

define('OF_ROOT', dirname(__DIR__));

$GLOBALS['of_config'] = require OF_ROOT . '/config.php';

// Never show PHP errors to visitors; they go to the server's error log.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Web paths. The pages are served at /bundle, /packs, /fbt and /upsell (the website's .htaccess sends them
// to offers/index.php), so links and files use paths from the site's root, never relative ones.
// OF_WEB is this folder ("/offers/"), SITE_WEB the website ("/").
(function (): void {
    $up = static fn(string $p): string => rtrim(str_replace('\\', '/', dirname($p)), '/');
    $dir = $up((string) ($_SERVER['SCRIPT_NAME'] ?? '/offers/index.php'));
    if (basename($dir) === 'api') {
        $dir = $up($dir);
    }
    define('OF_WEB', $dir . '/');
    define('SITE_WEB', $up($dir) . '/');
})();

/** A value from config.php. */
function of_config(string $key, mixed $default = null): mixed
{
    return $GLOBALS['of_config'][$key] ?? $default;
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

/** A heading without its <em> tags, for page titles and labels. */
function plain(string $text): string
{
    return str_replace(['<em>', '</em>'], '', $text);
}

/** Address of a file in assets/, with its change time so browsers fetch new versions. */
function asset(string $path): string
{
    $file = OF_ROOT . '/assets/' . $path;
    return OF_WEB . 'assets/' . $path . '?v=' . (is_file($file) ? filemtime($file) : '1');
}

/** Address of a feature page, such as /packs. */
function page_url(string $slug): string
{
    return SITE_WEB . $slug;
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

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

/* ---------- free setup plan ---------- */

/**
 * The plan's answers from a request, keeping only known options:
 * ['types' => ['beauty', ...], 'buy' => 'one'|'more'|'', 'goal' => 'yes'|'no'|''].
 * "types" may be a list (types[]=…) or one comma-separated value (from the expert form).
 */
function plan_read(array $src, array $planner): array
{
    $q = $planner['questions'];
    $types = $src['types'] ?? [];
    if (is_string($types)) {
        $types = explode(',', $types);
    }
    $types = array_map(static fn($t) => is_string($t) ? $t : '', is_array($types) ? $types : []);
    $one = static function (string $key) use ($src, $q): string {
        $v = $src[$key] ?? '';
        return is_string($v) && isset($q[$key]['options'][$v]) ? $v : '';
    };
    return [
        'types' => array_values(array_intersect(array_keys($q['types']['options']), $types)),
        'buy'   => $one('buy'),
        'goal'  => $one('goal'),
    ];
}

function plan_complete(array $a): bool
{
    return $a['types'] !== [] && $a['buy'] !== '' && $a['goal'] !== '';
}

/** The three offers (keys of 'catalog') with the most points; the same rules as the page's script. */
function plan_top(array $a, array $planner): array
{
    $catalog = $planner['catalog'];
    $score = array_fill_keys(array_keys($catalog), 0);
    $add = static function (array $points) use (&$score): void {
        foreach ($points as $k => $v) {
            if (isset($score[$k])) {
                $score[$k] += $v;
            }
        }
    };
    foreach ($a['types'] as $t) {
        $add($planner['scores']['types'][$t] ?? []);
    }
    $add($planner['scores']['buy'][$a['buy']] ?? []);
    $add($planner['scores']['goal'][$a['goal']] ?? []);

    $order = array_flip(array_keys($catalog));
    $keys = array_keys($score);
    usort($keys, static fn($x, $y) => ($score[$y] <=> $score[$x]) ?: ($order[$x] <=> $order[$y]));
    $picked = [];
    $perPage = [];
    foreach ($keys as $k) {
        $page = $catalog[$k][2];
        if (($perPage[$page] ?? 0) >= 2) {
            continue;
        }
        $perPage[$page] = ($perPage[$page] ?? 0) + 1;
        $picked[] = $k;
        if (count($picked) === 3) {
            break;
        }
    }
    return $picked;
}

/* ---------- session and headers ---------- */

/** The session holds only the form's security token, the time the page was shown and a send counter. */
function of_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('brix_of');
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
    if (empty($_SESSION['of_csrf']) || !is_string($_SESSION['of_csrf'])) {
        $_SESSION['of_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['of_csrf'];
}

function send_security_headers(): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://www.googletagmanager.com https://*.clarity.ms; style-src 'self' 'unsafe-inline'; "
        . "img-src 'self' data: https://*.clarity.ms https://c.bing.com https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com; font-src 'self'; connect-src 'self' https://*.clarity.ms https://c.bing.com https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com; object-src 'none'; base-uri 'self'; "
        . "form-action 'self'; frame-ancestors 'self'");
}
