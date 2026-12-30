<?php
/**
 * Revenue growth calculator: input rules, validation and the calculation.
 *
 * The result formulas live only here, on the server. The browser computes
 * nothing but the Step 1 AOV (revenue ÷ orders), which the visitor sees anyway.
 * Results leave the server only after a lead is saved (api/submit-demo.php)
 * or for a session that already saved one (api/reveal-results.php).
 */
declare(strict_types=1);

if (!defined('BRIX_APP')) {
    http_response_code(404);
    exit;
}

/** Currencies the visitor can pick. The locale only controls number formatting in the browser. */
function calc_currencies(): array
{
    return [
        'USD' => ['label' => 'USD ($)',  'locale' => 'en-US'],
        'EUR' => ['label' => 'EUR (€)',  'locale' => 'en-US'],
        'GBP' => ['label' => 'GBP (£)',  'locale' => 'en-US'],
        'INR' => ['label' => 'INR (₹)',  'locale' => 'en-IN'],
        'AUD' => ['label' => 'AUD (A$)', 'locale' => 'en-US'],
        'CAD' => ['label' => 'CAD (C$)', 'locale' => 'en-US'],
    ];
}

/**
 * Accepted ranges. Server limits are a little wider than the sliders so a
 * value typed in Step 1 (for example a high AOV) is never rejected unfairly.
 */
function calc_rules(): array
{
    return [
        'total_revenue'           => ['label' => 'Total revenue',    'min' => 1,   'max' => 1_000_000_000_000, 'int' => false],
        'number_of_orders'        => ['label' => 'Number of orders', 'min' => 1,   'max' => 100_000_000,       'int' => true],
        'monthly_visitors'        => ['label' => 'Monthly visitors', 'min' => 100, 'max' => 5_000_000,         'int' => true],
        'conversion_rate'         => ['label' => 'Conversion rate',  'min' => 0.1, 'max' => 20,                'int' => false],
        'current_aov'             => ['label' => 'Current AOV',      'min' => 1,   'max' => 1_000_000,         'int' => false],
        'aov_increase_percentage' => ['label' => 'AOV increase',     'min' => 1,   'max' => 100,               'int' => false],
    ];
}

/** Slider settings sent to the browser (ranges only, no formulas). */
function calc_slider_config(): array
{
    return [
        'monthly_visitors'        => ['min' => 500, 'max' => 2_000_000, 'scale' => 'log'],
        'conversion_rate'         => ['min' => 0.1, 'max' => 10,  'step' => 0.1],
        'current_aov'             => ['min' => 1,   'max' => 200, 'step' => 1, 'dynamic' => true],
        'aov_increase_percentage' => ['min' => 1,   'max' => 40,  'step' => 1, 'presets' => [5, 10, 15, 20, 30]],
    ];
}

/** Starting values: an example store whose 30-day numbers agree with each other (20,000 × 2.5% = 500 orders). */
function calc_defaults(): array
{
    return [
        'currency'                => 'USD',
        'total_revenue'           => 25000,
        'number_of_orders'        => 500,
        'monthly_visitors'        => 20000,
        'conversion_rate'         => 2.5,
        'current_aov'             => 50,
        'aov_increase_percentage' => 10,
    ];
}

/** Parse a number sent as JSON number or string ("25,000", " 49.90 "). Returns null when it isn't one. */
function calc_parse_number(mixed $value): ?float
{
    if (is_int($value) || is_float($value)) {
        $n = (float) $value;
    } elseif (is_string($value)) {
        $s = str_replace([',', ' ', "\u{00A0}", '_'], '', trim($value));
        if ($s === '' || !preg_match('/^-?\d+(\.\d+)?$/', $s)) {
            return null;
        }
        $n = (float) $s;
    } else {
        return null;
    }
    return is_finite($n) ? $n : null;
}

/**
 * Validate the six calculator inputs and the currency.
 * Returns [array $clean, array $errors] where errors are keyed by field.
 */
function calc_validate(array $input): array
{
    $clean = [];
    $errors = [];

    $currency = strtoupper(clean_line($input['currency'] ?? 'USD', 3));
    if (!array_key_exists($currency, calc_currencies())) {
        $errors['currency'] = 'Choose one of the listed currencies.';
    }
    $clean['currency'] = $currency;

    foreach (calc_rules() as $field => $rule) {
        $n = calc_parse_number($input[$field] ?? null);
        $label = $rule['label'];

        if ($n === null) {
            $errors[$field] = "Enter a number for {$label}.";
            continue;
        }
        if ($n < 0) {
            $errors[$field] = "{$label} can't be negative.";
            continue;
        }
        if ($rule['int'] && floor($n) != $n) {
            $errors[$field] = "{$label} must be a whole number.";
            continue;
        }
        if ($n < $rule['min']) {
            $errors[$field] = $field === 'number_of_orders'
                ? 'Number of orders must be at least 1.'
                : "{$label} must be at least " . calc_plain_number($rule['min']) . '.';
            continue;
        }
        if ($n > $rule['max']) {
            $errors[$field] = "{$label} must be " . calc_plain_number($rule['max']) . ' or less.';
            continue;
        }
        $clean[$field] = $rule['int'] ? (int) $n : round($n, 2);
    }

    return [$clean, $errors];
}

function calc_plain_number(float|int $n): string
{
    return floor($n) == $n ? number_format($n) : rtrim(rtrim(number_format($n, 2), '0'), '.');
}

/**
 * The calculation, exactly as specified:
 *   Estimated new AOV        = current AOV × (1 + increase % / 100)
 *   Estimated monthly orders = monthly visitors × conversion rate / 100
 *   Extra monthly revenue    = monthly orders × (new AOV − current AOV)
 *   Extra yearly revenue     = extra monthly revenue × 12
 * Money is rounded to whole units for display; yearly is 12 × the rounded
 * monthly figure so the two numbers always agree on screen.
 */
function calc_compute(array $in): array
{
    $current = (float) $in['current_aov'];
    $pct = (float) $in['aov_increase_percentage'];

    $newAov = $current * (1 + $pct / 100);
    $monthlyOrders = $in['monthly_visitors'] * $in['conversion_rate'] / 100;
    $extraMonthly = round($monthlyOrders * ($newAov - $current));
    $extraYearly = $extraMonthly * 12;

    return [
        'currency'                => $in['currency'],
        'current_aov'             => round($current, 2),
        'aov_increase_percentage' => round($pct, 2),
        'new_aov'                 => round($newAov, 2),
        'monthly_orders'          => (int) round($monthlyOrders),
        'extra_monthly'           => (float) $extraMonthly,
        'extra_yearly'            => (float) $extraYearly,
    ];
}
