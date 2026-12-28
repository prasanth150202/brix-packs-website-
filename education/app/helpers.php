<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

/** Read a value from config.php. */
function config(string $key, $default = null)
{
    static $config = null;
    $config ??= require BASE_PATH . '/config.php';
    return $config[$key] ?? $default;
}

/** Escape for HTML text and attributes. Use on every value that isn't trusted HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Asset URL with a file-time version so browsers can cache it for a long time. */
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = BASE_PATH . '/assets/' . $path;
    return 'assets/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

/** App Store install URL with the UTM tags from config.php; $cta becomes utm_content. */
function install_url(string $cta = 'cta'): string
{
    $base  = (string) config('install_url', '');
    $query = http_build_query((array) config('utm', []) + ['utm_content' => $cta]);
    return $base . (str_contains($base, '?') ? '&' : '?') . $query;
}

/** href, tracking id and new-tab attributes for an install button. Use inside an <a> tag. */
function install_attrs(string $cta): string
{
    $attrs = ' href="' . e(install_url($cta)) . '" data-cta="' . e($cta) . '"';
    if (config('install_new_tab', true)) {
        $attrs .= ' target="_blank" rel="noopener"';
    }
    return $attrs;
}

/** Line icon from the sprite in views/partials/sprite.php. */
function icon(string $name, string $class = 'i'): string
{
    return '<svg class="' . e($class) . '" aria-hidden="true"><use href="#i-' . e($name) . '"/></svg>';
}

/** Product drawing from the sprite: serum, jar, tube or toner. */
function product(string $name, string $extraClass = ''): string
{
    $class = trim('pr ' . $extraClass);
    return '<svg class="' . e($class) . '" aria-hidden="true"><use href="#' . e($name) . '"/></svg>';
}

/** Reveal-animation delay attribute, e.g. delay(0.12) gives style="--d:0.12s". */
function delay(float $seconds): string
{
    return $seconds > 0 ? ' style="--d:' . round($seconds, 2) . 's"' : '';
}

/** Render a template from views/ with the given variables. */
function partial(string $template, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require BASE_PATH . '/views/' . $template . '.php';
}

/** Install button (opens the App Store with UTM tags). */
function install_button(string $label, string $cta, string $class = 'btn solid'): string
{
    return '<a class="' . e($class) . '"' . install_attrs($cta) . '>' . e($label) . icon('arrow') . '</a>';
}

/** Button that links inside the page, tracked by its CTA id. */
function link_button(string $label, string $href, string $cta, string $class = 'btn solid'): string
{
    return '<a class="' . e($class) . '" href="' . e($href) . '" data-cta="' . e($cta) . '">' . e($label) . icon('arrow') . '</a>';
}

/** Chapter label above a chapter title: "Chapter 2 of 10 — The experiment". */
function lesson_head(array $chapters, string $id): string
{
    foreach ($chapters as $n => [$chapterId, , $label]) {
        if ($chapterId === $id) {
            return '<p class="lh rv"><span class="ch">Chapter ' . ($n + 1) . ' of ' . count($chapters) . '</span>' . e($label) . '</p>';
        }
    }
    return '';
}

/** "Key takeaway" box that closes a chapter, with optional buttons (already-built HTML). */
function takeaway(string $text, string $actions = ''): string
{
    $html = '<div class="cf rv' . ($actions !== '' ? ' has-acts' : '') . '"><div><p class="tk">' . icon('bulb') . 'Key takeaway</p><p class="tq">' . e($text) . '</p></div>';
    if ($actions !== '') {
        $html .= '<div class="acts">' . $actions . '</div>';
    }
    return $html . '</div>';
}
