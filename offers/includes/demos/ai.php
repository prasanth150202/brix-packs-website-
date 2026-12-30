<?php
// Brix AI animation: the merchant types a prompt and Brix AI builds a draft offer.
// Steps: 0 empty box, 1 typing, 2 building, 3 the draft to review.
if (!defined('BRIX_OF')) { http_response_code(404); exit; }
?>
<div class="demo d-ai" data-seq="1000,1900,1300,3800" data-step="0" role="img" aria-label="<?= e($demoLabel) ?>">
  <div class="ai-box" aria-hidden="true">
    <p class="ai-h"><?= icon('spark') ?>Ask Brix AI</p>
    <div class="ai-in"><span class="typed" style="--n: <?= mb_strlen($c['ai']['prompt']) ?>"><?= e($c['ai']['prompt']) ?></span><span class="caret"></span><span class="ai-go"><?= icon('arrow') ?></span></div>
    <p class="ai-wait"><span class="spin"></span>Building your offer…</p>
    <div class="ai-out">
      <p class="ai-tag">Draft ready to review</p>
      <div class="dc-prod"><img src="<?= e(asset('img/serum.jpg')) ?>" alt="" width="56" height="56" loading="lazy"><p><b>Glow Serum · 2-pack</b><small>2 bottles · save 10%</small></p><b class="ai-price">$54</b></div>
      <div class="ai-btns"><span>Edit</span><span class="pub">Review and publish</span></div>
    </div>
  </div>
</div>
