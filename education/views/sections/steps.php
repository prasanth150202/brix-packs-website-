<section class="lesson" id="steps">
  <?= lesson_head($c['chapters'], 'steps') ?>
  <div class="two">
    <div>
      <h2 class="rv">How to create your first Shopify bundle <em>in 5 steps</em></h2>
      <?php /* Each step is a button: tapping it jumps the walkthrough to that step. */ ?>
      <ol class="steps rv" id="stepList">
        <?php foreach ($c['steps'] as $step): ?>
        <li><button type="button"><span><b><?= e($step['title']) ?></b> — <?= e($step['text']) ?></span></button></li>
        <?php endforeach; ?>
      </ol>
      <?= install_button('Launch your first bundle free', 'steps-install', 'btn solid shine rv') ?>
    </div>

    <?php /* Animated walkthrough. Replace with a real 60-second video here when one is recorded. */ ?>
    <figure class="walk rv" id="walk"<?= delay(.1) ?> aria-label="Walkthrough of building a combo page, step by step">
      <div class="win">
        <div class="wtop"><span class="dots"><i></i><i></i><i></i></span><span>Brix · New combo page</span><button class="wplay" id="walkPlay" type="button" aria-pressed="false"><?= icon('pause') ?><span>Pause</span></button></div>
        <div class="wbody">
          <div class="wr act"><span class="wn">1</span><div><p class="wl">Hero product</p><div class="pcs"><span class="pc on"><?= product('serum') ?>Face serum · best-seller</span></div></div></div>
          <div class="wr act"><span class="wn">2</span><div><p class="wl">Natural partners</p><div class="pcs"><span class="pc lt"><?= product('jar') ?>Moisturizer</span><span class="pc lt"><?= product('tube') ?>SPF 50</span><span class="ws">often in the same orders</span></div></div></div>
          <div class="wr act"><span class="wn">3</span><div><p class="wl">Bundle price</p><div class="price"><b>$70</b><span>vs current AOV $40</span><em class="okb"><?= icon('check') ?>Above AOV</em></div></div></div>
          <div class="wr act"><span class="wn">4</span><div><p class="wl">Show it on</p><div class="tgs"><span class="tg"><i></i>Product page</span><span class="tg"><i></i>Combo page</span><span class="tg"><i></i>Cart</span></div></div></div>
          <div class="wr act"><span class="wn">5</span><div><p class="wl">Measure for 14 days</p><div class="spark"><?php foreach ([30, 34, 32, 38, 41, 39, 46, 52, 50, 58, 63, 70, 76, 84] as $h): ?><i style="--h:<?= $h ?>%"></i><?php endforeach; ?></div><div class="kp"><span>AOV</span><span>Bundle take rate</span><span>Revenue per visitor</span></div></div></div>
        </div>
        <div class="wprog" aria-hidden="true"><?= str_repeat('<i></i>', count($c['steps'])) ?></div>
      </div>
      <figcaption>Walkthrough: building a combo page · tap a step to jump to it</figcaption>
    </figure>
  </div>

  <?= takeaway($c['takeaways']['steps']) ?>
</section>
