<?php
/**
 * Shopify bundles tutorial: a top-of-funnel page at /top-funnel.
 * Words: includes/content.php. Settings (links, videos, Google Sheet): config.php. Layout: includes/page.php.
 */
declare(strict_types=1);

define('BRIX_TF', true);
require __DIR__ . '/includes/bootstrap.php';

$c = require __DIR__ . '/includes/content.php';

// The checklist form's security token, and when the page was shown (a bot check in api/checklist.php).
tf_session();
$csrf = csrf_token();
$_SESSION['tf_shown_at'] = time();
session_write_close();

// Only videos that have a YouTube id are listed; with none, the section is left out.
$videos = array_values(array_filter((array) tf_config('videos', []), fn($v) => trim((string) ($v['youtube'] ?? '')) !== ''));

// The checklist form's result when it was sent without JavaScript (api/checklist.php sends the visitor back here).
$result = in_array($_GET['checklist'] ?? '', ['sent', 'error', 'invalid'], true) ? $_GET['checklist'] : '';

send_security_headers();
header('Cache-Control: no-cache, private');
if ($result !== '') {
    header('X-Robots-Tag: noindex');
}

require __DIR__ . '/includes/page.php';
