<?php /* Desktop chapter rail: reading progress, chapters (ticked once read) and an install card. */ ?>
<aside class="rail" aria-label="Chapters">
  <p class="r-t">The AOV playbook</p>
  <div class="r-p"><span class="r-bar"><i id="railBar"></i></span><span id="railPct">0%</span></div>
  <ol class="r-list">
    <?php foreach ($c['chapters'] as $n => [$id, $label]): ?>
    <li><a href="#<?= e($id) ?>"><span class="r-n"><?= $n + 1 ?></span><?= e($label) ?><?= icon('check', 'i r-ck') ?></a></li>
    <?php endforeach; ?>
  </ol>
  <div class="r-cta">
    <b>Put the playbook to work</b>
    <p>Bundles, packs and cart upsells in one Shopify app. $0 to install.</p>
    <a class="btn inv sm"<?= install_attrs('rail-install') ?>>Install BRIX for free</a>
  </div>
</aside>
