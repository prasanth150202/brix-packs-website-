<section class="lesson" id="aov">
  <?= lesson_head($c['chapters'], 'aov') ?>
  <h2 class="rv">What is average order value (AOV)?</h2>
  <p class="def-p rv">Average order value is the average amount a customer spends per order. <b>AOV = total revenue ÷ number of orders.</b> Raising AOV grows revenue from the traffic you already pay for — the fastest ways on Shopify are product bundles, quantity discounts, free-shipping thresholds and cart upsells.</p>

  <?php /* Live formula: assets/js/main.js recalculates AOV as the reader types. */ ?>
  <div class="formula rv" aria-label="Try the AOV formula">
    <label for="fRev">Total revenue<span class="fin"><span>$</span><input id="fRev" type="number" inputmode="decimal" min="0" step="1" value="10000"></span></label>
    <span class="op" aria-hidden="true">÷</span>
    <label for="fOrd">Orders<span class="fin"><input id="fOrd" type="number" inputmode="numeric" min="1" step="1" value="250"></span></label>
    <span class="op" aria-hidden="true">=</span>
    <div class="res"><small>AOV</small><b id="fAov" aria-live="polite">$40</b></div>
    <p class="hint">Type in your own numbers from Shopify Analytics for the same period.</p>
  </div>

  <?= takeaway($c['takeaways']['aov'], link_button('Calculate your AOV upside', '#calculator', 'aov-calculator')) ?>
</section>
