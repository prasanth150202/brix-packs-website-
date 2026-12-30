<?php
/**
 * POST api/submit-demo.php  (JSON)
 *
 * Validates the demo form and the calculator inputs, saves the lead, and only
 * then calculates and returns the results. Any failure returns ok:false and
 * no results, so the page stays locked.
 */
declare(strict_types=1);

define('BRIX_APP', true);
require dirname(__DIR__) . '/includes/bootstrap.php';

$body = api_guard();

// Session limit: 10 attempts per 10 minutes (validation errors count too).
if (!throttle('submit', 10, 600)) {
    json_response(['ok' => false, 'code' => 'rate_limited', 'message' => 'Too many attempts. Please wait a few minutes and try again.'], 429);
}

// Spam traps: a hidden field people never see, and a minimum time on the page.
$honeypot = clean_line($body['website'] ?? '', 200);
$renderedAt = (int) ($_SESSION['brix_form_ts'] ?? 0);
if ($honeypot !== '' || $renderedAt === 0 || time() - $renderedAt < (int) config('min_fill_seconds', 3)) {
    error_log('[brix-aov] spam check blocked a submission');
    json_response(['ok' => false, 'code' => 'spam', 'message' => 'We could not accept this request. Please check your details and try again.'], 422);
}

[$lead, $leadErrors] = lead_validate($body);
[$calc, $calcErrors] = calc_validate($body);

if ($leadErrors || $calcErrors) {
    json_response([
        'ok'      => false,
        'code'    => 'validation',
        'message' => $leadErrors
            ? 'Please check the highlighted fields.'
            : 'Some calculator numbers are out of range. Check steps 1 and 2, then try again.',
        'errors'  => $leadErrors + $calcErrors,
    ], 422);
}

$meta = lead_meta($body);
$results = calc_compute($calc);

try {
    if (lead_recent_count_for_ip($meta['ip_hash']) >= (int) config('max_leads_per_ip_hour', 5)) {
        json_response(['ok' => false, 'code' => 'rate_limited', 'message' => 'We have already received several requests from your network. Please try again later.'], 429);
    }
    $saved = lead_save($lead, $calc, $results, $meta);
} catch (Throwable $e) {
    error_log('[brix-aov] lead save failed: ' . $e->getMessage());
    json_response([
        'ok'      => false,
        'code'    => 'server',
        'message' => "We couldn't save your request just now. Please try again in a minute.",
    ], 500);
}

// The lead is stored: unlock this session. New session id guards against fixation.
session_regenerate_id(true);
$_SESSION['brix_lead'] = [
    'id'         => $saved['id'],
    'first_name' => lead_first_name($lead['full_name']),
    'store_host' => lead_store_host($lead['store_url']),
    'email'      => $lead['email'],
    'at'         => time(),
];
$_SESSION['brix_inputs'] = $calc;

// Also add it to the BRIX Google Sheet, after this reply has gone out (Google takes a few seconds).
// If Google is slow or down, the lead is still saved above and the results still unlock.
lead_send_to_sheet_later($lead, (int) $saved['id']);

json_response([
    'ok'        => true,
    'duplicate' => $saved['duplicate'],
    'message'   => $saved['duplicate']
        ? 'Welcome back. We have updated your demo request with these numbers.'
        : 'Your demo request is in. Here are your results.',
    'lead'      => [
        'first_name' => $_SESSION['brix_lead']['first_name'],
        'store_host' => $_SESSION['brix_lead']['store_host'],
        'email'      => $lead['email'],
    ],
    'results'   => $results,
]);
