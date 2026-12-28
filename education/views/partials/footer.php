<footer class="foot">
  <div class="wrap foot-in">
    <span>© <?= date('Y') ?> <?= e(config('company')) ?></span>
    <nav aria-label="Footer"><?php foreach ($c['footer_links'] as [$href, $label]): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach; ?></nav>
  </div>
</footer>

<div class="stick" id="stick" aria-hidden="true" inert>
  <div class="stick-in">
    <p><b>Ready for bigger orders?</b><span> Free plan available.</span></p>
    <a class="btn inv sm"<?= install_attrs('sticky-install') ?>>Install free</a>
    <button class="stick-x" id="stickX" type="button" aria-label="Hide this bar"><?= icon('x') ?></button>
  </div>
</div>
