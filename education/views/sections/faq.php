<section class="lesson" id="faq">
  <?= lesson_head($c['chapters'], 'faq') ?>
  <h2 class="rv">Questions merchants ask <em>about AOV</em></h2>
  <div class="faqs rv">
    <?php foreach ($c['faq'] as $i => $f): ?>
    <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($f['q']) ?><span class="pm"><?= icon('plus') ?></span></summary><p><?= e($f['a']) ?></p></details>
    <?php endforeach; ?>
  </div>
  <a class="btn line rv"<?= install_attrs('faq-install') ?>>Start on the free plan</a>
</section>
