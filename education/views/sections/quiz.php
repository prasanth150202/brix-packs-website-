<?php $total = count($c['quiz']); ?>
<section class="lesson" id="quiz">
  <?= lesson_head($c['chapters'], 'quiz') ?>
  <div class="quiz rv">
    <h2>Test yourself: <em><?= $total ?> questions, 1 minute</em></h2>
    <p class="lead">Pick an answer to see why it's right, with a link back to the part of the guide that covers it.</p>
    <div class="qhead"><span id="qCount">0 of <?= $total ?> answered</span><span class="qbar"><i id="qBar"></i></span></div>

    <?php /* Scoring runs in assets/js/main.js; data-ans is the index of the right option. */ ?>
    <?php foreach ($c['quiz'] as $i => $q): ?>
    <div class="q" data-ans="<?= (int) $q['answer'] ?>">
      <p class="qq"><span>Q<?= $i + 1 ?></span><?= e($q['q']) ?></p>
      <div class="opts"><?php foreach ($q['options'] as $opt): ?><button type="button"><?= e($opt) ?></button><?php endforeach; ?></div>
      <p class="ex" hidden><b class="vd"></b> <?= e($q['why']) ?> <a href="<?= e($q['link'][0]) ?>"><?= e($q['link'][1]) ?></a></p>
    </div>
    <?php endforeach; ?>

    <div class="qres" id="qRes" hidden aria-live="polite">
      <p class="qsc" id="qScore"><?= $total ?>/<?= $total ?></p>
      <div><h3 id="qTitle">Perfect score.</h3><p id="qMsg">You know the playbook. Now run it on your store.</p></div>
      <div class="row">
        <?= install_button('Put it into practice — install free', 'quiz-install') ?>
        <button class="btn line" type="button" id="qReset"><?= icon('replay') ?>Retake the quiz</button>
      </div>
    </div>
  </div>
</section>
