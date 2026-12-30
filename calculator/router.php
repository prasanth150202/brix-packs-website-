<?php
/**
 * Router for PHP's built-in server (local development only):
 *
 *   php -S localhost:8000 router.php
 *
 * Mirrors .htaccess: serves index.php, api/*.php and assets/, blocks the rest.
 */
declare(strict_types=1);

$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

if (preg_match('#(^|/)\.#', $path)
    || preg_match('#^/(config|includes|database|tests)(/|$)#', $path)
    || preg_match('#^/(README\.md|router\.php)$#', $path)
    || preg_match('#\.(sql|md|ini|log|env)$#i', $path)) {
    http_response_code(404);
    echo 'Not found';
    return true;
}

if ($path === '/' || $path === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}

if (preg_match('#^/api/(submit-demo|reveal-results)\.php$#', $path)) {
    require __DIR__ . $path;
    return true;
}

if (str_starts_with($path, '/assets/') && is_file(__DIR__ . $path)) {
    return false; // Let the built-in server send the static file.
}

http_response_code(404);
echo 'Not found';
return true;
