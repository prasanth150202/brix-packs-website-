<section class="lesson" id="levers">
  <div class="sh">
    <?= lesson_head($c['chapters'], 'levers') ?>
    <h2 class="rv">6 proven ways to increase AOV on Shopify — <em>before and after</em></h2>
    <p class="lead rv">Each demo switches between the store before and after the lever. Tap Before or After to compare at your own pace.</p>
  </div>
  <div class="levers">
    <?php foreach ($c['levers'] as $i => $lever): ?>
    <article class="lv rv"<?= delay(($i % 2) * .08) ?> id="<?= e($lever['id']) ?>">
      <div class="demo">
        <div class="ba"><button type="button" aria-pressed="true">Before</button><button type="button" aria-pressed="false">After</button></div>
        <?php partial('demos/' . $lever['demo']); ?>
      </div>
      <h3><?= $i + 1 ?>. <?= e($lever['title']) ?></h3>
      <p><b>Before:</b> <?= e($lever['before']) ?> <b>After:</b> <?= e($lever['after']) ?></p>
      <a class="tlink"<?= install_attrs($lever['cta_id']) ?>><?= e($lever['cta']) ?><?= icon('arrow') ?></a>
    </article>
    <?php endforeach; ?>
  </div>

  <?= takeaway($c['takeaways']['levers'], install_button('Try all 6 levers free on your store', 'levers-install', 'btn solid shine')) ?>
</section>
