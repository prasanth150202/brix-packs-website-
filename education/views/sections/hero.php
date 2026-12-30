<section class="hero" id="top">
  <div class="wrap hero-g">
    <div>
      <p class="kicker rv">The Shopify AOV playbook · 2027</p>
      <h1 class="rv"<?= delay(.05) ?>>How to increase average order value on Shopify — <em>without buying more traffic</em></h1>
      <p class="lead rv"<?= delay(.12) ?>>Two stores. The same 1,000 visitors. One earns far more per order. This guide shows exactly why — product bundles, quantity packs and cart upsells — with real before/after store flows.</p>
      <div class="ctas rv" id="heroCtas"<?= delay(.18) ?>>
        <a class="btn solid lg shine" href="#experiment" data-cta="hero-experiment">See Merchant A vs Merchant B<?= icon('down') ?></a>
        <a class="btn line lg"<?= install_attrs('hero-install') ?>>Install BRIX for free</a>
      </div>
      <p class="meta rv"<?= delay(.24) ?>><span><?= icon('tag') ?>Free to install</span><span><?= icon('layers') ?>6 AOV levers explained</span><span><?= icon('clock') ?>4-minute read</span></p>
    </div>

    <?php /* Animation: shopper A buys 1 item, shopper B adds a 3-item combo; order totals tick up (assets/js/main.js). */ ?>
    <figure class="split rv" id="split"<?= delay(.15) ?> aria-label="Animation: shopper A buys 1 item for $30, shopper B adds a 3-item combo for $70">
      <p class="hand" aria-hidden="true">+133% per order<svg><use href="#i-scribble"/></svg></p>
      <div class="phones">
        <div class="phone a"><div class="ps">
          <div class="ph"><b>Shopper A</b><span>Product page</span></div>
          <div class="stage"><?= product('serum') ?></div>
          <p class="pname">Hydrating face serum</p>
          <span class="fake">Add to cart</span>
          <div class="tot"><span><?= icon('bag') ?><i class="cnt" data-n="1">1</i></span><b data-to="30">$30</b></div>
        </div></div>
        <div class="phone b"><div class="ps">
          <div class="ph"><b>Shopper B</b><span>Combo page</span></div>
          <div class="stage"><span class="ribbon">Complete routine — save 10%</span><?= product('serum') ?><?= product('jar', 'pop') ?><?= product('tube', 'pop') ?></div>
          <p class="pname">Serum + moisturizer + SPF</p>
          <span class="fake">Add routine</span>
          <div class="tot"><span><?= icon('bag') ?><i class="cnt" data-n="3">3</i></span><b data-to="70">$70</b></div>
        </div></div>
      </div>
      <div class="cmp">
        <div class="cb"><span>Shopper A</span><span class="track"><i style="--w:43%"></i></span><b>$30</b></div>
        <div class="cb b"><span>Shopper B</span><span class="track"><i style="--w:100%"></i></span><b>$70</b></div>
        <p class="cmp-note"><b>+133%</b> order value from the same kind of visitor</p>
      </div>
      <figcaption>Same ad, same visitor, different first page</figcaption>
    </figure>
  </div>
</section>
