<?php
/**
 * Hero: copy on the left, the calculator card on the right. Expects $inputs, $sliders, $unlocked.
 */
if (!defined('BRIX_APP')) { http_response_code(404); exit; }
$explore = (string) config('explore_url', '#features');
?>
<section class="hero" aria-labelledby="hero-title">
  <div class="wrap hero__grid">
    <div class="hero__copy">
      <p class="eyebrow">Free average order value calculator</p>
      <h1 class="hero__title" id="hero-title">AOV calculator: find your average order value&nbsp;— and discover the <em>revenue potential</em> hidden in every order</h1>
      <p class="hero__lead">Work out your AOV from revenue and orders, then see how much extra revenue a bigger average order could add every month and every year.</p>
      <div class="hero__ctas">
        <a class="btn btn--primary btn--lg hero__go" href="#calculator" data-start-calculator>Calculate My Growth Potential <?= icon('arrow', 'ic ic--arrow') ?>
          <span class="hand hand--free" aria-hidden="true">it's free!<svg class="hand__ar" viewBox="0 0 40 34"><path pathLength="1" d="M36 4C30 18 20 26 6 28"/><path pathLength="1" d="M14 21l-8 7 9 4"/></svg></span>
        </a>
        <a class="btn btn--outline btn--lg" href="<?= e($explore) ?>"<?= link_attrs($explore) ?>>Know More About BRIX</a>
      </div>
      <p class="hero__formula">AOV = total revenue ÷ number of orders</p>
      <p class="hand hand--try" aria-hidden="true">try it with<br>your numbers
        <svg class="hand__ar hand__ar--side" viewBox="0 0 120 70"><path pathLength="1" d="M4 40C30 64 74 62 112 22"/><path pathLength="1" d="M98 22l14 0 1 14"/></svg>
        <svg class="hand__ar hand__ar--down" viewBox="0 0 50 70"><path pathLength="1" d="M10 4C36 18 40 40 28 64"/><path pathLength="1" d="M18 54l10 10 11-9"/></svg>
      </p>
    </div>
    <?php render('sections/calculator', compact('inputs', 'sliders', 'unlocked')); ?>
  </div>
</section>
