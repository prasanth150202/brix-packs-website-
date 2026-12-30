<?php
// Frequently bought together animation: a $25 tee page with $9 socks pre-ticked.
// Steps: 0 product page, 1 the add-on appears pre-ticked, 2 tap, 3 both added ($34).
if (!defined('BRIX_OF')) { http_response_code(404); exit; }
?>
<div class="demo d-fbt" data-seq="1500,1800,800,3200" data-step="0" role="img" aria-label="<?= e($demoLabel) ?>">
  <div class="dc" aria-hidden="true">
    <div class="pdp"><img src="<?= e(asset('img/tee.jpg')) ?>" alt="" width="120" height="120" loading="lazy"><p><small>Apparel</small><b>Classic logo tee</b><span>$25</span></p></div>
    <div class="dc-btn"><span class="v0">Add to cart · $25</span><span class="v1">Add both to cart · $34</span><span class="v3"><?= icon('check') ?>2 items added</span><span class="tap"></span></div>
    <div class="fbt">
      <p class="fbt-h">Frequently bought together <i><?= icon('spark') ?>AI pick</i></p>
      <div class="fbt-row"><span class="tick"><?= icon('check') ?></span><img src="<?= e(asset('img/socks.jpg')) ?>" alt="" width="44" height="44" loading="lazy"><p><b>Everyday socks</b><small>1 pair</small></p><b>+$9</b></div>
      <p class="fbt-total">Total for both <b>$34</b></p>
    </div>
  </div>
</div>
