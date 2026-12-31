<?php
/**
 * Site footer, the demo modal, the mobile unlock bar and the closing tags.
 */
declare(strict_types=1);

if (!defined('BRIX_APP')) {
    http_response_code(404);
    exit;
}
?>
</main>

<footer class="site-footer">
  <div class="wrap site-footer__bar">
    <p>© <?= date('Y') ?> BRIX · Built for Shopify</p>
    <nav class="site-footer__links" aria-label="Footer">
      <a href="#calculator">AOV calculator</a>
      <a href="#how-it-works">How to calculate AOV</a>
      <a href="#features">Features</a>
      <a href="#faq">FAQ</a>
      <a href="<?= e(config('install_url')) ?>"<?= link_attrs(config('install_url')) ?>>Install BRIX for free</a>
      <a href="<?= e(config('privacy_url')) ?>"<?= link_attrs(config('privacy_url')) ?>>Privacy Policy</a>
      <a href="<?= e(config('terms_url')) ?>"<?= link_attrs(config('terms_url')) ?>>Terms and Conditions</a>
    </nav>
  </div>
  <div class="wrap site-footer__note">
    <p>Calculator results are estimates, not guaranteed results.</p>
  </div>
</footer>

<?php render('partials/demo-modal'); ?>
<?php render('partials/unlock-bar'); ?>
<div class="sr-only" aria-live="polite" data-announce></div>
</body>
</html>
