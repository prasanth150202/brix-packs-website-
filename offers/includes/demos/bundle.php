<?php
// Bundles animation: Merchant A (single product) next to Merchant B (combo page).
// Steps: 0 both pages, 1 the shopper adds A's cleanser ($18), 2 the same shopper adds B's Glow Kit ($59.50), 3 the difference.
if (!defined('BRIX_OF')) { http_response_code(404); exit; }
$img = static fn(string $name): string => '<img src="' . e(asset('img/' . $name . '.jpg')) . '" alt="" width="120" height="120" loading="lazy">';
?>
<div class="demo d-ab" data-seq="1400,1700,1900,3600" data-step="0" role="img" aria-label="<?= e($demoLabel) ?>">
  <div class="ab" aria-hidden="true">
    <div class="dc st st-a">
      <p class="st-h"><b>Merchant A</b><small>Single product</small></p>
      <div class="st-pics"><?= $img('serum') ?></div>
      <p class="st-name"><b>Gentle cleanser</b><span>$18</span></p>
      <div class="dc-btn">Add to cart<span class="tap"></span></div>
      <p class="order">Order <b>$18</b></p>
    </div>
    <div class="dc st st-b">
      <p class="st-h"><b>Merchant B</b><small>Combo page</small></p>
      <div class="st-pics"><?= $img('serum') ?><?= $img('sunscreen') ?><?= $img('cream') ?></div>
      <p class="st-name"><b>The Glow Kit</b><span><s>$70</s> $59.50</span></p>
      <div class="dc-btn">Add the kit<span class="tap"></span></div>
      <p class="order">Order <b>$59.50</b></p>
    </div>
  </div>
  <p class="ab-diff" aria-hidden="true">Same shopper · <b>$41.50 more</b> in one order</p>
</div>
