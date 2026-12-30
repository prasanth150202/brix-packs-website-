<?php
// BRIX AI animation: the merchant types this page's prompt and BRIX AI builds its draft offer ($ai, from the page's 'ai').
// Steps: 0 empty box, 1 typing, 2 building, 3 the draft to review.
if (!defined('BRIX_OF')) { http_response_code(404); exit; }
$draft = $ai['draft'];
?>
<div class="demo d-ai" data-seq="1000,1900,1300,3800" data-step="0" role="img" aria-label="<?= e($demoLabel) ?>">
  <div class="ai-box" aria-hidden="true">
    <p class="ai-h"><?= icon('spark') ?>Ask BRIX AI</p>
    <div class="ai-in"><span class="typed" style="--n: <?= mb_strlen($ai['prompt']) ?>"><?= e($ai['prompt']) ?></span><span class="caret"></span><span class="ai-go"><?= icon('arrow') ?></span></div>
    <p class="ai-wait"><span class="spin"></span>Building your offer…</p>
    <div class="ai-out">
      <p class="ai-tag">Draft ready to review</p>
      <div class="dc-prod"><img src="<?= e(asset('img/' . $draft['img'] . '.jpg')) ?>" alt="" width="56" height="56" loading="lazy"><p><b><?= e($draft['name']) ?></b><small><?= e($draft['detail']) ?></small></p><b class="ai-price"><?= e($draft['price']) ?></b></div>
      <div class="ai-btns"><span>Edit</span><span class="pub">Review and publish</span></div>
    </div>
  </div>
</div>
