<?php
// Lesson 2 animation: a build-your-own box fills up; 10% off unlocks at 3 items. Steps: 0 empty, 1-3 one item each.
if (!defined('BRIX_TF')) { http_response_code(404); exit; }
$items = [
    ['cookies', 'Cookies', '$12', 1],
    ['almonds', 'Almonds', '$14', 0],
    ['mug', 'Mug', '$16', 2],
    ['socks', 'Socks', '$9', 3],
    ['tote', 'Tote', '$18', 0],
    ['cap', 'Cap', '$15', 0],
];
?>
<div class="demo d-box" data-seq="1300,1000,1000,3400" data-step="0" role="img" aria-label="<?= e($l['demo_label']) ?>">
  <div class="dc" aria-hidden="true">
    <div class="dc-head"><b>Build your gift box</b><small>Choose 3, get 10% off</small></div>
    <div class="bx-grid">
      <?php foreach ($items as [$img, $name, $price, $k]): ?>
      <div class="bx-item"<?= $k ? ' data-k="' . $k . '"' : '' ?>><img src="<?= e(asset('img/' . $img . '.jpg')) ?>" alt="" width="80" height="80" loading="lazy"><span><?= e($name) ?></span><b><?= e($price) ?></b><?php if ($k): ?><i class="ok"><?= icon('check') ?></i><span class="tap"></span><?php endif; ?></div>
      <?php endforeach; ?>
    </div>
    <div class="bx-box">
      <div class="slots">
        <span class="slot sl1"><img src="<?= e(asset('img/cookies.jpg')) ?>" alt="" loading="lazy"></span>
        <span class="slot sl2"><img src="<?= e(asset('img/mug.jpg')) ?>" alt="" loading="lazy"></span>
        <span class="slot sl3"><img src="<?= e(asset('img/socks.jpg')) ?>" alt="" loading="lazy"></span>
      </div>
      <div class="msgs">
        <p class="m m0">Add 3 items to unlock <b>10% off</b></p>
        <p class="m m1">Add 2 more to unlock <b>10% off</b></p>
        <p class="m m2">Add 1 more to unlock <b>10% off</b></p>
        <p class="m m3"><b>10% off unlocked</b> · <s>$37</s> $33.30</p>
      </div>
      <i class="bar"><b></b></i>
    </div>
  </div>
</div>
