<?php
/**
 * Unit checks for the server-side calculator and lead validation. No database needed.
 *
 *   php tests/run.php
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('BRIX_APP', true);
define('BRIX_ROOT', dirname(__DIR__));
require BRIX_ROOT . '/config/env.php';
$GLOBALS['brix_config'] = require BRIX_ROOT . '/config/app.php';
require BRIX_ROOT . '/includes/helpers.php';
require BRIX_ROOT . '/includes/calculator.php';
require BRIX_ROOT . '/includes/leads.php';

$pass = 0;
$fail = 0;
function check(string $name, bool $ok, string $detail = ''): void
{
    global $pass, $fail;
    $ok ? $pass++ : $fail++;
    echo ($ok ? '  ok   ' : '  FAIL ') . $name . ($ok || $detail === '' ? '' : "  ->  {$detail}") . "\n";
}

echo "Calculation\n";
[$in, $err] = calc_validate([
    'currency' => 'USD', 'total_revenue' => '25,000', 'number_of_orders' => '500',
    'monthly_visitors' => 20000, 'conversion_rate' => 2.5, 'current_aov' => 50, 'aov_increase_percentage' => 10,
]);
check('valid inputs pass', $err === [], json_encode($err));
$r = calc_compute($in);
check('new AOV = 50 x 1.10 = 55.00', $r['new_aov'] === 55.0, (string) $r['new_aov']);
check('monthly orders = 20,000 x 2.5% = 500', $r['monthly_orders'] === 500, (string) $r['monthly_orders']);
check('extra monthly = 500 x 5 = 2,500', $r['extra_monthly'] === 2500.0, (string) $r['extra_monthly']);
check('extra yearly = 2,500 x 12 = 30,000', $r['extra_yearly'] === 30000.0, (string) $r['extra_yearly']);

[$in2] = calc_validate(['currency' => 'INR', 'total_revenue' => 999, 'number_of_orders' => 7,
    'monthly_visitors' => 63000, 'conversion_rate' => 2.5, 'current_aov' => 58, 'aov_increase_percentage' => 5]);
$r2 = calc_compute($in2);
check('PDF example: new AOV 60.90', $r2['new_aov'] === 60.9, (string) $r2['new_aov']);
check('PDF example: extra monthly 4,568', $r2['extra_monthly'] === 4568.0, (string) $r2['extra_monthly']);
check('yearly is 12 x rounded monthly', $r2['extra_yearly'] === 4568.0 * 12, (string) $r2['extra_yearly']);
check('currency echoed', $r2['currency'] === 'INR');

echo "Calculator validation\n";
$base = ['currency' => 'USD', 'total_revenue' => 25000, 'number_of_orders' => 500, 'monthly_visitors' => 20000,
    'conversion_rate' => 2.5, 'current_aov' => 50, 'aov_increase_percentage' => 10];
$cases = [
    'empty revenue'       => ['total_revenue', ''],
    'text revenue'        => ['total_revenue', 'abc'],
    'negative revenue'    => ['total_revenue', -100],
    'zero orders'         => ['number_of_orders', 0],
    'fractional orders'   => ['number_of_orders', 2.5],
    'negative orders'     => ['number_of_orders', '-5'],
    'visitors too high'   => ['monthly_visitors', 9_000_000],
    'conversion too low'  => ['conversion_rate', 0],
    'AOV under 1'         => ['current_aov', 0.5],
    'increase over 100'   => ['aov_increase_percentage', 150],
    'unknown currency'    => ['currency', 'XYZ'],
    'array instead of number' => ['total_revenue', [1, 2]],
    'INF string'          => ['total_revenue', 'INF'],
];
foreach ($cases as $label => [$field, $value]) {
    [, $e] = calc_validate([$field => $value] + $base);
    check("rejects {$label}", isset($e[$field]), json_encode($e));
}

echo "Lead validation\n";
$lead = ['full_name' => 'Priya  Sharma', 'email' => 'Priya@GlowStore.com', 'store_url' => 'glowstore.myshopify.com/',
    'phone' => ' +1 415 555 0134 '];
[$clean, $e] = lead_validate($lead);
check('valid lead passes', $e === [], json_encode($e));
check('name spaces collapsed', $clean['full_name'] === 'Priya Sharma', $clean['full_name']);
check('email lowercased', $clean['email'] === 'priya@glowstore.com', $clean['email']);
check('store URL normalised', $clean['store_url'] === 'https://glowstore.myshopify.com', $clean['store_url']);
check('phone trimmed', $clean['phone'] === '+1 415 555 0134', (string) $clean['phone']);
$keys = array_keys($clean);
sort($keys);
check('only the four form fields are kept', $keys === ['email', 'full_name', 'phone', 'store_url'], json_encode($keys));
check('first name', lead_first_name('Priya Sharma') === 'Priya');
check('store host strips www', lead_store_host('https://www.brand.com') === 'brand.com');

$badLeads = [
    'empty name'          => ['full_name', ''],
    'name with digits'    => ['full_name', 'R2D2'],
    'name with URL'       => ['full_name', 'http://spam.example'],
    'bad email'           => ['email', 'not-an-email'],
    'email no TLD'        => ['email', 'a@b'],
    'empty store'         => ['store_url', ''],
    'store with spaces'   => ['store_url', 'my store.com'],
    'store no dot'        => ['store_url', 'localhost'],
    'store javascript:'   => ['store_url', 'javascript:alert(1)'],
    'store ftp'           => ['store_url', 'ftp://brand.com'],
    'store with login'    => ['store_url', 'https://user:pass@brand.com'],
    'missing phone'       => ['phone', ''],
    'short phone'         => ['phone', '123'],
    'letters in phone'    => ['phone', '+1 555 CALL NOW'],
];
foreach ($badLeads as $label => [$field, $value]) {
    [, $e] = lead_validate([$field => $value] + $lead);
    check("rejects {$label}", isset($e[$field]), json_encode($e));
}
[$c] = lead_validate(['store_url' => 'https://Brand.com/collections/all?x=1#top'] + $lead);
check('store URL keeps path, drops query', $c['store_url'] === 'https://brand.com/collections/all', $c['store_url']);
[$c, $e] = lead_validate(['phone' => '+91 98765 43210', 'full_name' => "José O'Neil-Smith"] + $lead);
check('accepts international phone and accented name', $e === [], json_encode($e));

$GLOBALS['brix_config']['phone_required'] = false;
[$c, $e] = lead_validate(['phone' => ''] + $lead);
check('PHONE_REQUIRED=false makes phone optional', $e === [] && $c['phone'] === null, json_encode($e));
$GLOBALS['brix_config']['phone_required'] = true;

echo "\n{$pass} passed, {$fail} failed\n";
exit($fail === 0 ? 0 : 1);
