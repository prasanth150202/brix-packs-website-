<?php
/**
 * Loaded first by index.php and every api/*.php endpoint.
 * Sets up config, error handling, the session and security headers.
 */
declare(strict_types=1);

if (!defined('BRIX_APP')) {
    http_response_code(404);
    exit;
}

define('BRIX_ROOT', dirname(__DIR__));

require BRIX_ROOT . '/config/env.php';
$GLOBALS['brix_config'] = require BRIX_ROOT . '/config/app.php';
require BRIX_ROOT . '/config/database.php';
require BRIX_ROOT . '/includes/helpers.php';
require BRIX_ROOT . '/includes/security.php';
require BRIX_ROOT . '/includes/calculator.php';
require BRIX_ROOT . '/includes/leads.php';

date_default_timezone_set((string) config('timezone', 'UTC'));

// Never print PHP errors to visitors; log them instead.
error_reporting(E_ALL);
ini_set('display_errors', config('debug') ? '1' : '0');
ini_set('log_errors', '1');

start_secure_session();
send_security_headers();
