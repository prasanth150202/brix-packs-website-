<?php
// Lesson 3 animation: a serum page with sunscreen pre-ticked as an add-on.
// Steps: 0 product page, 1 the add-on appears pre-ticked, 2 tap, 3 both added.
if (!defined('BRIX_TF')) { http_response_code(404); exit; }
?>
<div class="demo d-fbt" data-seq="1500,1700,800,3000" data-step="0" role="img" aria-label="<?= e($l['demo_label']) ?>">
  <div class="dc" aria-hidden="true">
    <div class="pdp"><img src="<?= e(asset('img/serum.jpg')) ?>" alt="" width="120" height="120" loading="lazy"><p><small>Skincare</small><b>Glow Serum · 30 ml</b><span>$30</span></p></div>
    <div class="dc-btn"><span class="v0">Add to cart · $30</span><span class="v1">Add both to cart · $48</span><span class="v3"><?= icon('check') ?>2 items added</span><span class="tap"></span></div>
    <div class="fbt">
      <p class="fbt-h">Frequently bought together</p>
      <div class="fbt-row"><span class="tick"><?= icon('check') ?></span><img src="<?= e(asset('img/sunscreen.jpg')) ?>" alt="" width="44" height="44" loading="lazy"><p><b>Daily SPF 50</b><small>50 ml</small></p><b>+$18</b></div>
      <p class="fbt-total">Total for both <b>$48</b></p>
    </div>
  </div>
</div>
