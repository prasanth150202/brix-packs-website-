<?php
/**
 * BRIX AOV Revenue Growth Calculator: lead generation landing page.
 */
declare(strict_types=1);

define('BRIX_APP', true);
require __DIR__ . '/includes/bootstrap.php';

$content = require __DIR__ . '/includes/content.php';

// A session that already booked a demo sees its results again (fetched by calculator.js).
$leadSession = $_SESSION['brix_lead'] ?? null;
$unlocked = is_array($leadSession) && !empty($leadSession['id']);

$inputs = calc_defaults();
if ($unlocked && is_array($_SESSION['brix_inputs'] ?? null)) {
    [$saved, $errors] = calc_validate($_SESSION['brix_inputs']);
    if (!$errors) {
        $inputs = $saved;
    }
}

// Reference time for the "too fast to be human" spam check in api/submit-demo.php.
$_SESSION['brix_form_ts'] = time();

$sliders = calc_slider_config();

// Everything calculator.js needs. No formulas, no credentials, no results.
$boot = [
    'csrf'          => csrf_token(),
    'endpoints'     => ['submit' => 'api/submit-demo.php', 'reveal' => 'api/reveal-results.php'],
    'unlocked'      => $unlocked,
    'lead'          => $unlocked ? [
        'first_name' => (string) ($leadSession['first_name'] ?? ''),
        'store_host' => (string) ($leadSession['store_host'] ?? ''),
        'email'      => (string) ($leadSession['email'] ?? ''),
    ] : null,
    'inputs'        => $inputs,
    'sliders'       => $sliders,
    'phoneRequired' => (bool) config('phone_required', true),
];

$page = [
    'title'       => 'AOV Calculator: Find Your Average Order Value | BRIX',
    'description' => 'Find your average order value and discover the revenue potential hidden in every order. Free AOV calculator for Shopify stores from BRIX.',
];

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store'); // The page carries a per-session CSRF token.

require __DIR__ . '/includes/header.php';
render('sections/hero', compact('inputs', 'sliders', 'unlocked'));
render('sections/features', compact('content'));
render('sections/learn', compact('content'));
render('sections/final-cta');
require __DIR__ . '/includes/footer.php';
