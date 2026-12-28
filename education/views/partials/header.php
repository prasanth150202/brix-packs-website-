<div class="prog" id="prog" aria-hidden="true"></div>

<header class="top">
  <div class="wrap top-in">
    <a class="logo" href="#top" aria-label="<?= e(config('brand')) ?>, back to top"><img src="<?= e(asset('brix-logo-dark.png')) ?>" alt="<?= e(config('brand')) ?>" width="83" height="24"></a>
    <span class="tag">Bundles, packs &amp; cart upsells for Shopify — free plan available</span>
    <div class="top-r">
      <span>Free guide · 4-min read</span>
      <a class="btn solid sm"<?= install_attrs('header-install') ?>>Install free</a>
    </div>
  </div>
</header>

<?php /* Chapter chips for phones and tablets; desktop uses the chapter rail (views/partials/rail.php). */ ?>
<nav class="chap" aria-label="Chapters">
  <div class="wrap chap-in">
    <div class="chips" id="chips">
      <?php foreach ($c['chapters'] as $n => [$id, $label]): ?><a href="#<?= e($id) ?>"><?= $n + 1 ?>. <?= e($label) ?></a><?php endforeach; ?>
    </div>
    <span class="readpct" id="readpct">0% read</span>
  </div>
</nav>
