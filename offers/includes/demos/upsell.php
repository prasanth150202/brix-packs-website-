<?php
// Upsells animation: a cart drawer with the progress bar and an upsell slider.
// Steps: 0 $12 from free shipping, 1 the slider moves to the cap, 2 tap "Add", 3 free shipping unlocked.
if (!defined('BRIX_OF')) { http_response_code(404); exit; }
$img = static fn(string $name, int $size): string => '<img src="' . e(asset('img/' . $name . '.jpg')) . '" alt="" width="' . $size . '" height="' . $size . '" loading="lazy">';
?>
<div class="demo d-drawer" data-seq="1500,1300,900,3600" data-step="0" role="img" aria-label="<?= e($demoLabel) ?>">
  <div class="dc" aria-hidden="true">
    <div class="dc-head"><b>Your cart</b><small><span class="v0">2 items</span><span class="v3">3 items</span></small></div>
    <div class="ship"><p><?= icon('truck') ?><span class="v0">You're <b>$12</b> away from free shipping</span><span class="v3"><b>Free shipping unlocked</b></span></p><i class="bar"><b></b></i></div>
    <div class="cl"><?= $img('tee', 44) ?><p><b>Classic logo tee</b><small>Size M</small></p><b>$25</b></div>
    <div class="cl"><?= $img('socks', 44) ?><p><b>Everyday socks</b><small>1 pair</small></p><b>$9</b></div>
    <div class="cl new"><?= $img('cap', 44) ?><p><b>Canvas cap</b><small>One size</small></p><b>$12</b></div>
    <div class="slider">
      <p class="fbt-h">You may also like</p>
      <div class="track">
        <div class="sl"><?= $img('mug', 80) ?><p><b>Mug</b><small>$16</small></p><span class="add">Add</span></div>
        <div class="sl"><?= $img('cap', 80) ?><p><b>Canvas cap</b><small>$12</small></p><span class="add k"><span class="a0">Add</span><span class="a1"><?= icon('check') ?></span><span class="tap"></span></span></div>
        <div class="sl"><?= $img('tote', 80) ?><p><b>Tote</b><small>$18</small></p><span class="add">Add</span></div>
      </div>
    </div>
    <div class="sum"><span>Subtotal</span><b><span class="v0">$34</span><span class="v3">$46</span></b></div>
    <div class="dc-btn">Checkout</div>
  </div>
</div>
