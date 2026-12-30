<?php
// Packs animation: the shopper switches from 1 bottle to the 2-pack and the price updates.
// Steps: 0 one bottle, 1 tap, 2 two-pack picked.
if (!defined('BRIX_OF')) { http_response_code(404); exit; }
?>
<div class="demo d-packs" data-seq="1800,900,3400" data-step="0" role="img" aria-label="<?= e($demoLabel) ?>">
  <div class="dc" aria-hidden="true">
    <div class="dc-prod"><img src="<?= e(asset('img/serum.jpg')) ?>" alt="" width="56" height="56" loading="lazy"><p><b>Glow Serum · 30 ml</b><small>Vitamin C · daily use</small></p></div>
    <div class="dt t1"><span>1 bottle</span><b>$30</b></div>
    <div class="dt t2"><span>2 bottles · save 10% <i>Most popular</i></span><b>$54</b><span class="tap"></span></div>
    <div class="dt t3"><span>3 bottles · save 15%</span><b>$76.50</b></div>
    <div class="dc-btn"><span class="v0">Add to cart · $30</span><span class="v2">Add to cart · $54</span></div>
    <p class="save">$54 instead of $30: an 80% bigger order</p>
  </div>
</div>
