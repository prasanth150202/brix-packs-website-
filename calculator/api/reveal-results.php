<?php
/**
 * POST api/reveal-results.php  (JSON)
 *
 * Recalculates results for a session that has already booked a demo, so the
 * numbers keep updating as the visitor moves the sliders after unlocking.
 * Sessions without a saved lead get 403 and no numbers.
 */
declare(strict_types=1);

define('BRIX_APP', true);
require dirname(__DIR__) . '/includes/bootstrap.php';

$body = api_guard();

$lead = $_SESSION['brix_lead'] ?? null;
if (!is_array($lead) || empty($lead['id'])) {
    json_response([
        'ok'      => false,
        'code'    => 'locked',
        'locked'  => true,
        'message' => 'Book your demo to reveal your results.',
    ], 403);
}

// Sliders send one request per pause; this only stops runaway scripts.
if (!throttle('reveal', 120, 60)) {
    json_response(['ok' => false, 'code' => 'rate_limited', 'message' => 'Slow down a little, then try again.'], 429);
}

[$calc, $errors] = calc_validate($body);
if ($errors) {
    json_response([
        'ok'      => false,
        'code'    => 'validation',
        'message' => 'Some calculator numbers are out of range. Check steps 1 and 2.',
        'errors'  => $errors,
    ], 422);
}

$_SESSION['brix_inputs'] = $calc;

json_response([
    'ok'      => true,
    'lead'    => [
        'first_name' => (string) ($lead['first_name'] ?? ''),
        'store_host' => (string) ($lead['store_host'] ?? ''),
        'email'      => (string) ($lead['email'] ?? ''),
    ],
    'results' => calc_compute($calc),
]);
