<?php
/**
 * The calculator card, shown in the hero. Expects $inputs (current values), $sliders, $unlocked.
 *
 * While locked, the result values are random placeholder digits shown blurred.
 * Real results are never in this HTML: calculator.js asks the API for them
 * after a lead is saved.
 */
if (!defined('BRIX_APP')) { http_response_code(404); exit; }

$fmtInt = fn($n) => number_format((float) $n);
$fmtMoneyInput = fn($n) => floor((float) $n) == (float) $n ? number_format((float) $n) : number_format((float) $n, 2);

// Server-side starting positions so the sliders look right before JavaScript runs.
$vs = $sliders['monthly_visitors'];
$visitorsPos = (int) round(1000 * log(max($vs['min'], min($vs['max'], $inputs['monthly_visitors'])) / $vs['min']) / log($vs['max'] / $vs['min']));
$aovMax = max($sliders['current_aov']['max'], (int) ceil($inputs['current_aov'] * 2 / 50) * 50);

// Random placeholders: unreadable under the blur, and meaningless if someone removes it.
$decoy = [
    'new_aov'       => '$' . random_int(31, 98) . '.' . random_int(10, 99),
    'extra_monthly' => '+$' . random_int(2, 9) . ',' . random_int(100, 999),
    'extra_yearly'  => '+$' . random_int(24, 99) . ',' . random_int(100, 999),
];
$explore = (string) config('explore_url', '#features');
$lockIcon = $unlocked ? '' : icon('lock', 'ic result__lock');
$results = [
    'new_aov'       => ['New AOV', ''],
    'extra_monthly' => ['Extra / month', ' result--main'],
    'extra_yearly'  => ['Extra / year', ''],
];
?>
<div class="calc" id="calculator" role="region" aria-label="AOV calculator">
  <div class="calc__inputs">

    <!-- Step 1 -->
    <div class="calc__block" id="step-1">
      <h2 class="calc__title"><span class="calc__step">Step 1</span>Find your AOV</h2>

      <div class="field-row field-row--aov">
        <div class="field" data-field="total_revenue">
          <label for="total-revenue">Total revenue</label>
          <div class="input-shell">
            <span class="input-shell__prefix">$</span>
            <input id="total-revenue" type="text" inputmode="decimal" autocomplete="off" spellcheck="false"
                   value="<?= e($fmtMoneyInput($inputs['total_revenue'])) ?>" data-input="total_revenue"
                   aria-describedby="total-revenue-error" required maxlength="20">
          </div>
          <p class="field__error" id="total-revenue-error" data-error-for="total_revenue" hidden></p>
        </div>
        <div class="field" data-field="number_of_orders">
          <label for="number-of-orders">Number of orders</label>
          <div class="input-shell">
            <input id="number-of-orders" type="text" inputmode="numeric" autocomplete="off" spellcheck="false"
                   value="<?= e($fmtInt($inputs['number_of_orders'])) ?>" data-input="number_of_orders"
                   aria-describedby="number-of-orders-error" required maxlength="14">
          </div>
          <p class="field__error" id="number-of-orders-error" data-error-for="number_of_orders" hidden></p>
        </div>
        <div class="aov-box" data-aov-card aria-live="polite">
          <span>Your AOV</span>
          <strong data-aov-value>$50.00</strong>
        </div>
      </div>
    </div>

    <!-- Step 2 -->
    <div class="calc__block" id="step-2">
      <h2 class="calc__title"><span class="calc__step">Step 2</span>See what a higher AOV is worth</h2>
      <div class="sliders">

      <div class="slider" data-lever="monthly_visitors">
        <div class="slider__head">
          <label for="lv-visitors">Monthly visitors</label>
          <output for="lv-visitors" data-out="monthly_visitors"><?= e($fmtInt($inputs['monthly_visitors'])) ?></output>
        </div>
        <input class="range" type="range" id="lv-visitors" min="0" max="1000" step="1" value="<?= $visitorsPos ?>"
               data-range="monthly_visitors" aria-valuetext="<?= e($fmtInt($inputs['monthly_visitors'])) ?> visitors">
      </div>

      <div class="slider" data-lever="conversion_rate">
        <div class="slider__head">
          <label for="lv-conversion">Conversion rate</label>
          <output for="lv-conversion" data-out="conversion_rate"><?= e(rtrim(rtrim(number_format($inputs['conversion_rate'], 1), '0'), '.')) ?>%</output>
        </div>
        <input class="range" type="range" id="lv-conversion" min="<?= $sliders['conversion_rate']['min'] ?>" max="<?= $sliders['conversion_rate']['max'] ?>"
               step="<?= $sliders['conversion_rate']['step'] ?>" value="<?= e($inputs['conversion_rate']) ?>" data-range="conversion_rate">
      </div>

      <div class="slider" data-lever="current_aov">
        <div class="slider__head">
          <label for="lv-aov">Current AOV</label>
          <output for="lv-aov" data-out="current_aov">$<?= e(number_format($inputs['current_aov'], 2)) ?></output>
        </div>
        <input class="range" type="range" id="lv-aov" min="<?= $sliders['current_aov']['min'] ?>" max="<?= $aovMax ?>" step="1"
               value="<?= e(round($inputs['current_aov'])) ?>" data-range="current_aov">
      </div>

      <div class="slider" data-lever="aov_increase_percentage">
        <div class="slider__head">
          <label for="lv-increase">AOV increase from bundles and upsells</label>
          <output for="lv-increase" data-out="aov_increase_percentage">+<?= e((int) $inputs['aov_increase_percentage']) ?>%</output>
        </div>
        <input class="range" type="range" id="lv-increase" min="<?= $sliders['aov_increase_percentage']['min'] ?>" max="<?= $sliders['aov_increase_percentage']['max'] ?>"
               step="1" value="<?= e((int) $inputs['aov_increase_percentage']) ?>" data-range="aov_increase_percentage">
      </div>
      </div>
    </div>
  </div>

  <!-- Step 3 -->
  <div class="calc__results <?= $unlocked ? 'is-unlocked is-loading' : 'is-locked' ?>" id="step-3" data-vault>
    <h2 class="sr-only">Step 3 · Your revenue opportunity</h2>
    <div class="results" data-results>
      <?php foreach ($results as $key => [$label, $mod]): ?>
        <div class="result<?= $mod ?>" data-result="<?= $key ?>">
          <span class="result__label"><?= $lockIcon ?><?= e($label) ?></span>
          <strong class="result__value" data-value<?= $unlocked ? '' : ' aria-hidden="true"' ?>><?= $unlocked ? '&nbsp;' : e($decoy[$key]) ?></strong>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="calc__note">Same traffic and conversion rate assumed. An estimate, not a guarantee.</p>

    <div class="unlock" data-lock<?= $unlocked ? ' hidden' : '' ?>>
      <p class="unlock__title"><?= icon('lock', 'ic ic--sm') ?><span>Your Revenue Opportunity Is <em>Waiting</em></span></p>
      <p class="unlock__text">Your store could have significant untapped revenue potential. Book a personalised BRIX demo to reveal your estimated growth.</p>
      <button class="btn btn--primary btn--lg btn--block" type="button" data-open-demo>Unlock My Revenue Results</button>
    </div>

    <div class="reveal-msg" data-reveal-msg hidden>
      <p class="reveal-msg__title" data-reveal-title>Your Store's Revenue <em>Potential</em></p>
      <p class="reveal-msg__text" data-reveal-text></p>
      <a class="btn btn--outline btn--block" href="<?= e($explore) ?>"<?= link_attrs($explore) ?>>Know More About BRIX</a>
      <p class="reveal-msg__note" data-reveal-note></p>
    </div>
  </div>
</div>
