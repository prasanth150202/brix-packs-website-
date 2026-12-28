<section class="lesson" id="brix">
  <div class="promo rv">
    <div class="two">
      <div>
        <p class="kicker">Put it into practice</p>
        <h2>Run every AOV lever from one Shopify app: <em>BRIX</em></h2>
        <p class="lead">Everything in this playbook — bundles, packs, bundle builder, frequently bought together, cart progress bar and cart upsells — set up in minutes. Describe the offer you want and Brix AI builds it.</p>
        <ul class="ticks">
          <?php foreach ($c['brix_points'] as $point): ?>
          <li><?= icon('check') ?><?= e($point) ?></li>
          <?php endforeach; ?>
        </ul>
        <?= install_button('Install free on Shopify', 'brix-install', 'btn solid lg shine') ?>
      </div>

      <?php /* Brix AI demo: assets/js/main.js types each prompt and shows the matching result below. */ ?>
      <figure class="ai" id="ai" aria-label="Brix dashboard: create a bundle from a prompt">
        <div class="win">
          <div class="atop"><img src="<?= e(asset('favicon.png')) ?>" alt="" width="22" height="22">Brix dashboard<span class="pill"><?= icon('spark') ?>Brix AI</span></div>
          <div class="abody">
            <div class="ain"><?= icon('spark') ?><p><span id="aiTxt">Create a 3-step skincare routine bundle with my serum, save 10%</span><span class="caret"></span></p></div>
            <p class="ast"><span class="spin"></span><span id="aiSt">Ready to publish</span></p>
            <div class="aout">
              <div class="ao on">
                <div class="acard"><div class="trio"><?= product('serum') ?><?= product('jar') ?><?= product('tube') ?></div><div><p class="pt">Complete routine — save 10%</p><p>Serum + moisturizer + SPF</p><p class="pp">$70</p></div></div>
                <div class="atags"><span>Product page</span><span>Combo page</span><span class="go">Ready to publish</span></div>
              </div>
              <div class="ao">
                <div class="tier"><span class="rd"></span><span>1 pack</span><b>$30</b></div>
                <div class="tier t2"><span class="rd"></span><span>Buy 2, save 15%</span><em>Most popular</em><b>$51</b></div>
                <div class="tier"><span class="rd"></span><span>Buy 3, save 20%</span><b>$72</b></div>
                <div class="atags"><span>Best-seller product page</span><span class="go">Ready to publish</span></div>
              </div>
              <div class="ao">
                <div class="shipbox"><div class="srow"><span class="hl">You're $12 away from free shipping</span><b>$38</b></div><div class="sbar"><i></i><?= icon('truck') ?></div><div class="sgoal"><span>$0</span><span>Free shipping at $50</span></div></div>
                <div class="atags"><span>Cart drawer</span><span>Cart page</span><span class="go">Ready to publish</span></div>
              </div>
            </div>
          </div>
        </div>
        <figcaption>Brix dashboard — create a bundle from a prompt</figcaption>
      </figure>
    </div>
  </div>
</section>
