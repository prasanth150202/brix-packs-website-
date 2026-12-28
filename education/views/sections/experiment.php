<section class="lesson" id="experiment">
  <div class="sh">
    <?= lesson_head($c['chapters'], 'experiment') ?>
    <h2 class="rv">Merchant A vs Merchant B: same traffic, <em>different landing page</em></h2>
    <p class="lead rv">Both stores sell the same face serum at $30. Both get 1,000 visitors from the same ad. Merchant A sends shoppers to a single product page. Merchant B sends them to a combo page: serum + moisturizer + sunscreen as a “complete routine”.</p>
  </div>

  <?php /* The 25 order dots are drawn by assets/js/main.js, which also replays the run (15 of 25 B orders pick the $70 routine). */ ?>
  <div class="exp" id="exp">
    <article class="mc a rv">
      <h3>Merchant A · single product page</h3>
      <div class="flow" aria-label="Product page, add 1 serum, checkout">
        <ol class="fsteps"><li class="on">Product page</li><li>Add 1 serum</li><li>Checkout</li></ol>
        <div class="screen">
          <div class="scr on"><?= product('serum') ?><div class="pd"><p class="pt">Hydrating face serum</p><p class="pp">$30</p><span class="mb">Add to cart</span></div></div>
          <div class="scr"><div class="crt"><p class="ct">Cart · 1 item</p><div class="cl"><?= product('serum') ?>Face serum<b>$30</b></div><span class="mb">Checkout</span></div></div>
          <div class="scr"><span class="okc"><?= icon('check') ?></span><div class="pd"><p class="pt">Order placed</p><p class="pp">Total $30</p></div></div>
        </div>
      </div>
      <div class="orders">
        <div class="ol"><span>25 orders · 1 dot = 1 order</span><span class="lgd"><i></i>Serum $30</span></div>
        <div class="og" aria-hidden="true"></div>
      </div>
      <dl class="stats">
        <div><dt>Visitors</dt><dd>1,000</dd></div>
        <div><dt>Conversion rate</dt><dd>2.5%</dd></div>
        <div><dt>Orders</dt><dd data-k="ord">25</dd></div>
        <div><dt>AOV</dt><dd data-k="aov">$30</dd></div>
        <div class="rev"><dt>Revenue</dt><dd><span data-k="rev">$750</span></dd></div>
      </dl>
    </article>

    <article class="mc b rv"<?= delay(.12) ?>>
      <h3>Merchant B · combo page</h3>
      <div class="flow" aria-label="Combo page, pick the 3-step routine and save 10%, checkout">
        <ol class="fsteps"><li class="on">Combo page</li><li>Pick routine</li><li>Checkout</li></ol>
        <div class="screen">
          <div class="scr on"><div class="trio"><?= product('serum') ?><?= product('jar') ?><?= product('tube') ?></div><div class="pd"><p class="pt">Complete routine — save 10%</p><span class="opt sel"><span>3-step routine <em>Most picked</em></span><b>$70</b></span><span class="opt"><span>Serum only</span><b>$30</b></span></div></div>
          <div class="scr"><div class="crt"><p class="ct">Cart · 3 items</p><div class="cl"><?= product('serum') ?><?= product('jar') ?><?= product('tube') ?>3-step routine<b>$70</b></div><span class="mb">Checkout</span></div></div>
          <div class="scr"><span class="okc"><?= icon('check') ?></span><div class="pd"><p class="pt">Order placed</p><p class="pp">Total $70</p></div></div>
        </div>
      </div>
      <div class="orders">
        <div class="ol"><span>25 orders · 1 dot = 1 order</span><span><span class="lgd"><i class="bl"></i>Routine $70</span> &nbsp; <span class="lgd"><i></i>Serum $30</span></span></div>
        <div class="og" aria-hidden="true"></div>
      </div>
      <dl class="stats">
        <div><dt>Visitors</dt><dd>1,000</dd></div>
        <div><dt>Conversion rate</dt><dd>2.5%</dd></div>
        <div><dt>Orders</dt><dd data-k="ord">25</dd></div>
        <div><dt>AOV (60% pick the routine)</dt><dd data-k="aov">$54</dd></div>
        <div class="rev"><dt>Revenue</dt><dd><span data-k="rev">$1,350</span> <span class="up">(+80%)</span></dd></div>
      </dl>
    </article>
  </div>

  <div class="exp-ctl">
    <button class="btn line sm" id="expRun" type="button"><?= icon('replay') ?>Replay the experiment</button>
    <p class="note">Illustrative example: at Merchant B, 15 of 25 shoppers pick the $70 routine and 10 buy the serum alone (15 × $70 + 10 × $30 = $1,350; AOV $54). Replace with your own store data.</p>
  </div>

  <?= takeaway($c['takeaways']['experiment'], install_button('Build your combo page — install free', 'experiment-install', 'btn solid shine')) ?>
</section>
