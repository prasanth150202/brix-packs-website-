<?php
// Lesson 4 animation: the cart progress bar fills and an add-on unlocks free shipping.
// Steps: 0 $12 away, 1 tap "Add", 2 free shipping unlocked.
if (!defined('BRIX_TF')) { http_response_code(404); exit; }
?>
<div class="demo d-cart" data-seq="1800,900,3400" data-step="0" role="img" aria-label="<?= e($l['demo_label']) ?>">
  <div class="dc" aria-hidden="true">
    <div class="dc-head"><b>Your cart</b><small><span class="v0">2 items</span><span class="v2">3 items</span></small></div>
    <div class="ship">
      <p><?= icon('truck') ?><span class="v0">You're <b>$12</b> away from free shipping</span><span class="v2"><b>Free shipping unlocked</b></span></p>
      <i class="bar"><b></b></i>
    </div>
    <div class="cl"><img src="<?= e(asset('img/serum.jpg')) ?>" alt="" width="44" height="44" loading="lazy"><p><b>Glow Serum</b><small>30 ml</small></p><b>$30</b></div>
    <div class="cl"><img src="<?= e(asset('img/face-wash.jpg')) ?>" alt="" width="44" height="44" loading="lazy"><p><b>Gentle face wash</b><small>150 ml</small></p><b>$16</b></div>
    <div class="cl new"><img src="<?= e(asset('img/cream.jpg')) ?>" alt="" width="44" height="44" loading="lazy"><p><b>Hydra cream</b><small>Travel size</small></p><b>$12</b></div>
    <div class="up"><img src="<?= e(asset('img/cream.jpg')) ?>" alt="" width="44" height="44" loading="lazy"><p><small>Closes the gap</small><b>Hydra cream · $12</b></p><span class="add">Add<span class="tap"></span></span></div>
    <div class="sum"><span>Subtotal</span><b><span class="v0">$46</span><span class="v2">$58</span></b></div>
    <div class="dc-btn">Checkout</div>
  </div>
</div>
