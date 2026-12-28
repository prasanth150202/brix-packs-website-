<?php
// Starting slider values. The result card below is worked out from them, and assets/js/main.js recalculates on every change.
$calc = ['visitors' => 10000, 'conversion' => 2.5, 'aov' => 40, 'lift' => 25];

$orders   = $calc['visitors'] * $calc['conversion'] / 100;
$newAov   = $calc['aov'] * (1 + $calc['lift'] / 100);
$now      = $orders * $calc['aov'];
$after    = $orders * $newAov;
$perMonth = $after - $now;

$money = fn (float $n, int $d = 0): string => '$' . number_format($n, $d);
?>
<section class="lesson" id="calculator">
  <?= lesson_head($c['chapters'], 'calculator') ?>
  <div class="two">
    <div>
      <h2 class="rv">AOV calculator: how much revenue are you <em>leaving on the table?</em></h2>
      <p class="lead rv">Move the sliders to match your store. See what a higher average order value is worth each month and each year.</p>
      <div class="sliders rv">
        <div class="sl"><label for="cVis">Monthly visitors <b id="vVis"><?= number_format($calc['visitors']) ?></b></label><input type="range" id="cVis" min="1000" max="200000" step="1000" value="<?= $calc['visitors'] ?>"></div>
        <div class="sl"><label for="cConv">Conversion rate <b id="vConv"><?= number_format($calc['conversion'], 1) ?>%</b></label><input type="range" id="cConv" min="0.5" max="6" step="0.1" value="<?= $calc['conversion'] ?>"></div>
        <div class="sl"><label for="cAov">Current AOV <b id="vAov"><?= $money($calc['aov']) ?></b></label><input type="range" id="cAov" min="10" max="300" step="1" value="<?= $calc['aov'] ?>"></div>
        <div class="sl"><label for="cLift">AOV increase from bundles &amp; upsells <b id="vLift"><?= $calc['lift'] ?>%</b></label><input type="range" id="cLift" min="5" max="60" step="1" value="<?= $calc['lift'] ?>"></div>
      </div>
    </div>
    <div class="calc-card rv"<?= delay(.1) ?> aria-live="polite">
      <div class="cc2">
        <div><p class="cl2">New AOV</p><p class="cv" id="oAov"><?= $money($newAov, fmod($newAov, 1) == 0.0 ? 0 : 2) ?></p></div>
        <div><p class="cl2">Orders per month</p><p class="cv sm" id="oOrd"><?= number_format($orders) ?></p></div>
      </div>
      <p class="cl2">Extra revenue per month</p>
      <p class="cv hi" id="oMon">+<?= $money($perMonth) ?></p>
      <div class="ccb">
        <div><span>Revenue today</span><span class="track"><i id="bNow" style="width:<?= $after > 0 ? round($now / $after * 100, 2) : 0 ?>%"></i></span><b id="tNow"><?= $money($now) ?></b></div>
        <div><span>With higher AOV</span><span class="track"><i id="bNew" style="width:100%"></i></span><b id="tNew"><?= $money($after) ?></b></div>
      </div>
      <p class="cl2">Extra revenue per year</p>
      <p class="cv" id="oYr">+<?= $money($perMonth * 12) ?></p>
      <p class="fine">Assumes the same traffic and conversion rate. An estimate, not a guarantee.</p>
      <?= install_button('Capture this revenue — install free', 'calculator-install', 'btn inv shine') ?>
    </div>
  </div>

  <?= takeaway($c['takeaways']['calculator']) ?>
</section>
