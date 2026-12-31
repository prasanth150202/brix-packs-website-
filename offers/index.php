<?php
/**
 * The feature pages: /bundle, /packs, /fbt and /upsell. The website's .htaccess sends each of those
 * addresses here, with ?offer=bundle and so on.
 * Words: includes/content.php. Settings (links, Google Sheet): config.php. Layout: includes/page.php.
 */
declare(strict_types=1);

define('BRIX_OF', true);
require __DIR__ . '/includes/bootstrap.php';

$c = require __DIR__ . '/includes/content.php';

$slug = $_GET['offer'] ?? '';
if (!is_string($slug) || !isset($c['offers'][$slug])) {
    // /offers/ itself, or an unknown page: show the first feature page.
    header('Location: ' . page_url((string) array_key_first($c['offers'])), true, 302);
    exit;
}
$offer = $c['offers'][$slug];

// The expert form's security token, and when the page was shown (a bot check in api/expert.php).
of_session();
$csrf = csrf_token();
$_SESSION['of_shown_at'] = time();
// The setup plan's top 3 offers stay blurred until this visitor has sent the expert form (api/expert.php sets this).
$unlocked = !empty($_SESSION['of_unlocked']);
session_write_close();

// The free setup plan, when it was sent without JavaScript (the page's script shows it as answers are picked).
$answers = plan_read($_GET, $c['planner']);
$picks = plan_complete($answers) ? plan_top($answers, $c['planner']) : [];

// The expert form's result when it was sent without JavaScript (api/expert.php sends the visitor back here).
$result = $_GET['expert'] ?? '';
$result = is_string($result) && in_array($result, ['sent', 'error', 'name', 'phone', 'email', 'site'], true) ? $result : '';

send_security_headers();
header('Cache-Control: no-cache, private');
if (array_diff(array_keys($_GET), ['offer'])) {
    // A page with answers or a form result in its address is not a separate page for search engines.
    header('X-Robots-Tag: noindex');
}

require __DIR__ . '/includes/page.php';
