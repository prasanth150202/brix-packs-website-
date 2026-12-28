<section class="lesson" id="who">
  <div class="sh">
    <?= lesson_head($c['chapters'], 'who') ?>
    <h2 class="rv">Any Shopify store where customers <em>naturally buy more than one thing</em></h2>
  </div>
  <p class="find-l rv"><?= icon('bulb') ?><span>Find your first bundle idea <span>— pick your category</span></span></p>

  <?php /* Category cards switch the idea panel below (assets/js/main.js). The first category starts selected. */ ?>
  <div class="cats" role="group" aria-label="Store category">
    <?php foreach ($c['categories'] as $i => $cat): ?>
    <button class="cat rv"<?= delay($i * .06) ?> type="button" data-k="<?= e($cat['key']) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="ideaBox"><span class="ic"><?= icon($cat['icon']) ?></span><span class="ctt"><?= e($cat['title']) ?></span><span class="cd"><?= e($cat['text']) ?></span><span class="tickc"><?= icon('check') ?></span></button>
    <?php endforeach; ?>
  </div>

  <div class="idea-box rv" id="ideaBox" aria-live="polite">
    <?php foreach ($c['categories'] as $i => $cat): $idea = $cat['idea']; ?>
    <div class="idea" data-k="<?= e($cat['key']) ?>"<?= $i === 0 ? '' : ' hidden' ?>>
      <div>
        <p class="il">Your first bundle idea · <?= e($cat['title']) ?></p>
        <h3><?= e($idea['title']) ?></h3>
        <p><?= e($idea['text']) ?></p>
        <div class="levs"><?php foreach ($idea['levers'] as [$label, $href]): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach; ?></div>
      </div>
      <?= install_button($idea['cta'], $idea['cta_id']) ?>
    </div>
    <?php endforeach; ?>
  </div>

  <?= takeaway($c['takeaways']['who']) ?>
</section>
