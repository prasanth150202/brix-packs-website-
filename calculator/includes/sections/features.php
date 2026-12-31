<?php if (!defined('BRIX_APP')) { http_response_code(404); exit; } ?>
<section class="section" id="features" aria-labelledby="features-title">
  <div class="wrap split">
    <div class="split__head">
      <p class="eyebrow">How BRIX helps</p>
      <h2 class="sec-title" id="features-title">How BRIX helps <em>increase AOV</em></h2>
      <p class="sec-lead">Simple offers that help shoppers add one more item to the cart.</p>
      <a class="btn btn--outline" href="<?= e(config('install_url')) ?>"<?= link_attrs(config('install_url')) ?>>Install BRIX for free</a>
    </div>
    <ul class="feature-list">
      <?php foreach ($content['features'] as $f): ?>
        <li class="feature">
          <span class="feature__icon"><?= icon($f['icon']) ?></span>
          <div>
            <h3><?= e($f['title']) ?></h3>
            <p><?= e($f['text']) ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
