<section class="lesson" id="mistakes">
  <div class="sh">
    <?= lesson_head($c['chapters'], 'mistakes') ?>
    <h2 class="rv">4 bundle mistakes that <em>quietly lower your AOV</em></h2>
  </div>
  <div class="mist">
    <?php foreach ($c['mistakes'] as $i => $m): ?>
    <div class="mk rv"<?= delay(($i % 2) * .06) ?>><span class="ic"><?= icon('x') ?></span><h3><?= e($m['title']) ?></h3><p><?= e($m['text']) ?></p></div>
    <?php endforeach; ?>
  </div>

  <?= takeaway(
      $c['takeaways']['mistakes'],
      link_button('Test what you\'ve learned', '#quiz', 'mistakes-quiz', 'btn line') . install_button('Launch a bundle the right way — free', 'mistakes-install')
  ) ?>
</section>
