<?php
// Hero animation: a quick tour of the three offers, in place of the 60-second video.
// Steps: 0 one bottle, 1 the 2-pack is picked, 2 the Glow Kit, 3 its bundle price,
// 4 a cart $12 from free shipping (the add-on is tapped), 5 free shipping unlocked.
if (!defined('BRIX_OF')) { http_response_code(404); exit; }
$img = static fn(string $name, int $size): string => '<img src="' . e(asset('img/' . $name . '.jpg')) . '" alt="" width="' . $size . '" height="' . $size . '">';
?>
<div class="demo tour" data-seq="1700,2100,1500,2400,1800,2900" data-step="0" role="img" aria-label="<?= e($demoLabel) ?>">
  <div class="dc" aria-hidden="true">
    <div class="tabs"><span class="tb tb0">Packs</span><span class="tb tb1">Bundles</span><span class="tb tb2">Upsells</span></div>
    <div class="scenes">
      <div class="sc sc0">
        <div class="dc-prod"><?= $img('serum', 56) ?><p><b>Glow Serum · 30 ml</b><small>Vitamin C · daily use</small></p></div>
        <div class="dt t1"><span>1 bottle</span><b>$30</b></div>
        <div class="dt t2"><span>2 bottles · save 10% <i>Most popular</i></span><b>$54</b><span class="tap"></span></div>
        <div class="dt t3"><span>3 bottles · save 15%</span><b>$76.50</b></div>
        <div class="dc-btn"><span class="p0">Add to cart · $30</span><span class="p1">Add to cart · $54</span></div>
      </div>
      <div class="sc sc1">
        <div class="dc-head"><b>The Glow Kit</b><small>3 products, one price</small></div>
        <div class="kit">
          <div class="ki"><?= $img('serum', 80) ?><span>Glow Serum</span><b>$30</b></div>
          <i class="kp"><?= icon('plus') ?></i>
          <div class="ki"><?= $img('sunscreen', 80) ?><span>Daily SPF 50</span><b>$18</b></div>
          <i class="kp"><?= icon('plus') ?></i>
          <div class="ki"><?= $img('cream', 80) ?><span>Hydra cream</span><b>$22</b></div>
        </div>
        <div class="kit-total"><span>Bundle price</span><b><s>$70</s><span class="b0">$70</span><span class="b1">$59.50</span></b></div>
        <p class="kit-save">15% off when bought together</p>
        <div class="dc-btn"><span class="b0">Add the kit · $70</span><span class="b1">Add the kit · $59.50</span></div>
      </div>
      <div class="sc sc2">
        <div class="ship"><p><?= icon('truck') ?><span class="u0">You're <b>$12</b> away from free shipping</span><span class="u1"><b>Free shipping unlocked</b></span></p><i class="bar"><b></b></i></div>
        <div class="cl"><?= $img('serum', 44) ?><p><b>Glow Serum</b><small>2-pack</small></p><b>$54</b></div>
        <div class="cl new"><?= $img('cream', 44) ?><p><b>Hydra cream</b><small>Travel size</small></p><b>$12</b></div>
        <div class="up"><?= $img('cream', 44) ?><p><small>Closes the gap</small><b>Hydra cream · $12</b></p><span class="add">Add<span class="tap"></span></span></div>
        <div class="sum"><span>Subtotal</span><b><span class="u0">$54</span><span class="u1">$66</span></b></div>
        <div class="dc-btn">Checkout</div>
      </div>
    </div>
  </div>
</div>
