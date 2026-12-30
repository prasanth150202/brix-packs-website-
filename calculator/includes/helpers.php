<?php
/**
 * Small view and response helpers shared by the page and the API.
 */
declare(strict_types=1);

if (!defined('BRIX_APP')) {
    http_response_code(404);
    exit;
}

/** Read a value from config/app.php. */
function config(string $key, mixed $default = null): mixed
{
    return $GLOBALS['brix_config'][$key] ?? $default;
}

/** Escape for HTML text and attributes. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Relative asset URL with a cache-busting version, so the site also works from a sub-folder. */
function asset(string $path): string
{
    $file = BRIX_ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return 'assets/' . ltrim($path, '/') . '?v=' . $v;
}

/** Inline SVG icon from the sprite in includes/partials/icons.php. */
function icon(string $name, string $class = 'ic'): string
{
    return '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"></use></svg>';
}

/** Render a file from includes/sections or includes/partials with local variables. */
function render(string $path, array $vars = []): void
{
    $file = BRIX_ROOT . '/includes/' . $path . '.php';
    if (!is_file($file)) {
        throw new RuntimeException('Missing view: ' . $path);
    }
    extract($vars, EXTR_SKIP);
    require $file;
}

/** Link attributes for external URLs (new tab, safe rel). */
function link_attrs(string $url): string
{
    return preg_match('#^https?://#i', $url) ? ' target="_blank" rel="noopener"' : '';
}

/** One nonce per request for the inline JSON boot block (see the CSP header). */
function csp_nonce(): string
{
    static $nonce = null;
    return $nonce ??= base64_encode(random_bytes(16));
}

function is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    return ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' && config('env') !== 'local';
}

/** Send a JSON response and stop. */
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, max-age=0');
    $json = (string) json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    // A known length lets the browser finish reading the reply while work after it carries on (lead_send_to_sheet_later).
    header('Content-Length: ' . strlen($json));
    echo $json;
    exit;
}

/** Decode a JSON request body with a size limit. Returns null when it is missing or invalid. */
function read_json_body(int $maxBytes = 16384): ?array
{
    $raw = file_get_contents('php://input', false, null, 0, $maxBytes + 1);
    if ($raw === false || $raw === '' || strlen($raw) > $maxBytes) {
        return null;
    }
    try {
        $data = json_decode($raw, true, 8, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return null;
    }
    return is_array($data) ? $data : null;
}

/** Trimmed single-line string from user input, with control characters removed. */
function clean_line(mixed $value, int $maxLength = 255): string
{
    if (!is_scalar($value)) {
        return '';
    }
    $s = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) $value) ?? '';
    $s = trim(preg_replace('/\s+/u', ' ', $s) ?? '');
    return mb_substr($s, 0, $maxLength);
}
