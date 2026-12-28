<section class="lesson" id="why">
  <?= lesson_head($c['chapters'], 'why') ?>
  <h2 class="rv">Traffic keeps getting more expensive. <em>Order value is the lever you control.</em></h2>
  <p class="lead rv">Every order already carries the cost of the click, the creative and the shipping. When each order is bigger, that cost is spread over more revenue — so the same ad budget returns more.</p>

  <div class="why-cards">
    <?php foreach ($c['why'] as $i => $card): ?>
    <div class="wc rv"<?= delay($i * .1) ?>><span class="ic"><?= icon($card['icon']) ?></span><h3><?= e($card['title']) ?></h3><p><?= e($card['text']) ?></p></div>
    <?php endforeach; ?>
  </div>

  <?= takeaway($c['takeaways']['why'], link_button('See the 6 AOV levers', '#levers', 'why-levers')) ?>
</section>
