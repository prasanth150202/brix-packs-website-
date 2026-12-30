<section class="final" id="install">
  <span class="orb" style="width:520px;height:520px;left:-160px;top:-220px"></span>
  <span class="orb" style="width:420px;height:420px;right:-120px;bottom:-220px;animation-delay:-6s"></span>
  <div class="wrap">
    <p class="kicker rv">Start on the free plan</p>
    <h2 class="rv">Same traffic. Bigger orders. <em>Start today.</em></h2>
    <p class="rv">Turn your product page into a combo page in minutes.</p>
    <?= install_button('Install BRIX for free', 'final-install', 'btn inv lg shine rv') ?>
    <div class="ftrust rv"><?php foreach ($c['final_points'] as $point): ?><span><?= icon('check') ?><?= e($point) ?></span><?php endforeach; ?></div>
  </div>
</section>
