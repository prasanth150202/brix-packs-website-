<?php
/**
 * How to calculate AOV (left), FAQ (right).
 */
if (!defined('BRIX_APP')) { http_response_code(404); exit; }
?>
<section class="section section--tint" id="how-it-works" aria-labelledby="how-title">
  <div class="wrap split split--even">
    <div class="learn">
      <p class="eyebrow">How to calculate average order value</p>
      <h2 class="sec-title" id="how-title">The AOV formula, <em>with an example</em></h2>
      <p>Average order value (AOV) is the average amount a customer spends each time they place an order. Divide your revenue by the number of orders in the same period.</p>
      <p class="formula">AOV = Total revenue ÷ Number of orders</p>
      <p><strong>Example:</strong> $25,000 in revenue from 500 orders = $50 AOV. Raise that to $60 with packs and bundles, keep the same 500 orders, and revenue grows to $30,000, with no extra traffic.</p>

      <a class="btn btn--primary" href="#calculator" data-start-calculator>Try it with your numbers</a>
    </div>

    <div class="faq-col" id="faq">
      <h2 class="faq-col__title">AOV calculator <em>FAQ</em></h2>
      <div class="faq">
        <?php foreach ($content['faq'] as $f): ?>
          <details class="qa">
            <summary><span><?= e($f['q']) ?></span><?= icon('plus', 'ic qa__icon') ?></summary>
            <p class="qa__a"><?= e($f['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
