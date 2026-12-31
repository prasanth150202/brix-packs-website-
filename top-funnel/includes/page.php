<?php
/**
 * The page. Expects $c (includes/content.php), $csrf, $videos and $result from index.php.
 */
declare(strict_types=1);

if (!defined('BRIX_TF')) {
    http_response_code(404);
    exit;
}

$install = (string) tf_config('install_url');
$more = (string) tf_config('more_url');
$pageUrl = (string) tf_config('page_url');
$installLink = '<a class="btn solid" href="' . e($install) . '"' . ext($install) . '>Install BRIX</a>';
$moreLink = '<a class="btn line" href="' . e($more) . '"' . ext($more) . '>Know more about BRIX</a>';
$hero = $c['hero'];
$card = $hero['card'];
$picked = (int) $card['picked'];
$form = $c['cta']['form'];
$faqLd = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(fn($q) => [
        '@type' => 'Question',
        'name' => $q[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]],
    ], $c['faq']['items']),
];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<script async src="/assets/gtm.js"></script>
<script async src="/assets/clarity.js"></script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($c['meta']['title']) ?></title>
<meta name="description" content="<?= e($c['meta']['description']) ?>">
<?php if ($pageUrl !== ''): ?>
<link rel="canonical" href="<?= e($pageUrl) ?>">
<meta property="og:url" content="<?= e($pageUrl) ?>">
<?php endif; ?>
<meta property="og:type" content="article">
<meta property="og:title" content="<?= e($c['meta']['title']) ?>">
<meta property="og:description" content="<?= e($c['meta']['description']) ?>">
<meta property="og:image" content="https://bundles.thebrix.io/assets/og-image.png">
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"BRIX","item":"https://bundles.thebrix.io/"},{"@type":"ListItem","position":2,"name":"How to sell bundles on Shopify","item":"https://bundles.thebrix.io/top-funnel/"}]}]}</script>
<meta name="theme-color" content="#0a0a0a">
<link rel="icon" type="image/png" href="<?= e(asset('img/favicon.png')) ?>">
<link rel="preload" href="assets/fonts/poppins-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/poppins-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<script type="application/ld+json"><?= json_encode($faqLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</head>
<body>
<svg width="0" height="0" class="sprite" aria-hidden="true">
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-down" viewBox="0 0 24 24"><path d="M12 5v14M6 13l6 6 6-6"/></symbol>
  <symbol id="i-ext" viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></symbol>
  <symbol id="i-truck" viewBox="0 0 24 24"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7M7 19a2 2 0 1 0 0-.01M17 19a2 2 0 1 0 0-.01"/></symbol>
  <symbol id="i-gift" viewBox="0 0 24 24"><path d="M4 11h16v9H4zM3 7h18v4H3zM12 7v13M12 7c-1.5-3-5-3.5-5-1.5S10 7 12 7zm0 0c1.5-3 5-3.5 5-1.5S14 7 12 7z"/></symbol>
</svg>
<a class="skip" href="#main">Skip to content</a>

<header class="top"><div class="wrap top-in">
  <a class="logo" href="<?= e($more) ?>"><img src="<?= e(asset('img/brix-logo-light.png')) ?>" alt="BRIX" width="90" height="26"></a>
  <p class="top-msg"><?= e($c['topbar']) ?></p>
  <div class="top-cta">
    <a class="btn ghost sm" href="<?= e($more) ?>"<?= ext($more) ?>>Know more<span class="xl"> about BRIX</span></a>
    <a class="btn inv sm" href="<?= e($install) ?>"<?= ext($install) ?>>Install BRIX</a>
  </div>
</div></header>

<main id="main">

<section class="hero" id="top"><div class="wrap hero-grid">
  <div class="hero-copy rv">
    <p class="eyebrow"><?= e($hero['eyebrow']) ?></p>
    <h1><?= rich($hero['title']) ?></h1>
    <p class="lead"><?= e($hero['lead']) ?></p>
    <div class="actions">
      <a class="btn solid" href="#lessons"><?= e($hero['start']) ?><?= icon('down') ?></a>
      <a class="btn line" href="<?= e($install) ?>"<?= ext($install) ?>>Install BRIX</a>
      <a class="btn line" href="<?= e($more) ?>"<?= ext($more) ?>>Know more about BRIX</a>
    </div>
    <p class="facts"><?= e($hero['facts']) ?></p>
  </div>

  <div class="hero-side rv">
    <p class="hand" aria-hidden="true"><?= e($hero['note']) ?><svg viewBox="0 0 70 46"><path d="M3 6c20-4 44 4 56 30M50 31l9 6 4-11"/></svg></p>
    <div class="pcard" id="heroPacks">
      <p class="pcard-label"><?= e($card['label']) ?></p>
      <p class="pcard-title"><?= e($card['product']) ?></p>
      <fieldset class="tiers">
        <legend class="sr">Choose a pack</legend>
        <?php foreach ($card['tiers'] as $i => $t): ?>
        <label class="tier">
          <input type="radio" name="hero-tier" value="<?= $i ?>" data-price="<?= e(money($t['price'])) ?>"<?= $i === $picked ? ' checked' : '' ?>>
          <span class="tier-name"><b><?= e($t['name']) ?></b><?= $t['extra'] !== '' ? ' · ' . e($t['extra']) : '' ?><?php if ($t['badge'] !== ''): ?><span class="badge"><?= e($t['badge']) ?></span><?php endif; ?></span>
          <span class="tier-price"><?= e(money($t['price'])) ?></span>
        </label>
        <?php endforeach; ?>
      </fieldset>
      <button class="btn solid full" type="button" id="heroAdd"><span class="lbl"><?= e($card['button']) ?> · <span id="heroPrice"><?= e(money($card['tiers'][$picked]['price'])) ?></span></span><span class="ok" aria-live="polite"></span></button>
    </div>
  </div>
</div></section>

<div class="stats"><div class="wrap stats-grid">
  <?php foreach ($c['stats'] as [$big, $small]): ?>
  <p><b><?= e($big) ?></b><span><?= e($small) ?></span></p>
  <?php endforeach; ?>
</div></div>

<section id="what"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><?= e($c['what']['eyebrow']) ?></p><h2><?= rich($c['what']['title']) ?></h2></div>
  <div class="cards c3">
    <?php foreach ($c['what']['cards'] as [$title, $text]): ?>
    <article class="card rv"><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
    <?php endforeach; ?>
  </div>
  <div class="actions after"><a class="btn line" href="#why"><?= e($c['what']['button']) ?><?= icon('down') ?></a></div>
</div></section>

<section id="why" class="dark"><div class="wrap split">
  <div class="rv">
    <p class="eyebrow"><?= e($c['why']['eyebrow']) ?></p>
    <h2><?= rich($c['why']['title']) ?></h2>
    <p class="sub"><?= e($c['why']['text']) ?></p>
    <div class="actions"><a class="btn inv" href="#who"><?= e($c['why']['button']) ?><?= icon('down') ?></a></div>
  </div>
  <div class="reasons">
    <?php foreach ($c['why']['reasons'] as [$title, $text]): ?>
    <article class="reason rv"><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="who"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><?= e($c['who']['eyebrow']) ?></p><h2><?= rich($c['who']['title']) ?></h2></div>
  <div class="cards c4">
    <?php foreach ($c['who']['cards'] as [$title, $text]): ?>
    <article class="card rv"><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="lessons" class="wash"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><?= e($c['lessons']['eyebrow']) ?></p><h2><?= rich($c['lessons']['title']) ?></h2></div>
  <?php foreach ($c['lessons']['items'] as $n => $l): ?>
  <article class="lesson" id="<?= e($l['id']) ?>">
    <div class="lesson-copy rv">
      <p class="tag">Lesson <?= $n + 1 ?></p>
      <h3><?= e($l['title']) ?></h3>
      <ol>
        <?php foreach ($l['steps'] as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
      </ol>
      <a class="btn solid" href="<?= e($install) ?>"<?= ext($install) ?>><?= e($l['button']) ?><?= icon('arrow') ?></a>
    </div>
    <div class="rv"><?php require TF_ROOT . '/includes/demos/' . $l['demo'] . '.php'; ?></div>
  </article>
  <?php endforeach; ?>
</div></section>

<section id="steps"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><?= e($c['steps']['eyebrow']) ?></p><h2><?= rich($c['steps']['title']) ?></h2></div>
  <div class="cards c3">
    <?php foreach ($c['steps']['cards'] as [$num, $title, $text]): ?>
    <article class="card step rv"><span class="num"><?= e($num) ?></span><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
    <?php endforeach; ?>
  </div>
  <div class="actions after"><?= $installLink ?><?= $moreLink ?><span class="note"><?= icon('check') ?><?= e($c['steps']['note']) ?></span></div>
</div></section>

<section id="features" class="wash"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><?= e($c['features']['eyebrow']) ?></p><h2><?= rich($c['features']['title']) ?></h2></div>
  <div class="cards c3">
    <?php foreach ($c['features']['cards'] as $i => [$title, $text]): ?>
    <article class="card feat rv"><span class="idx"><?= sprintf('%02d', $i + 1) ?></span><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
    <?php endforeach; ?>
  </div>
  <div class="actions after"><a class="btn line" href="<?= e($install) ?>"<?= ext($install) ?>><?= e($c['features']['button']) ?><?= icon('ext') ?></a></div>
</div></section>

<?php if ($videos): $first = $videos[0]; $yt = (string) tf_config('youtube_url'); ?>
<section id="videos"><div class="wrap split">
  <div class="rv">
    <p class="eyebrow"><?= e($c['videos']['eyebrow']) ?></p>
    <h2><?= rich($c['videos']['title']) ?></h2>
    <ol class="vlist">
      <?php foreach ($videos as $i => $v): ?>
      <li><button type="button" class="vbtn" data-video="<?= e($v['youtube']) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><span><?= $i + 1 ?>. <?= e($v['title']) ?></span><?php if ($v['length'] !== ''): ?><small><?= e($v['length']) ?></small><?php endif; ?></button></li>
      <?php endforeach; ?>
    </ol>
    <div class="actions">
      <?php if ($yt !== ''): ?><a class="btn line" href="<?= e($yt) ?>"<?= ext($yt) ?>><?= e($c['videos']['button']) ?><?= icon('ext') ?></a><?php endif; ?>
      <a class="btn solid" href="<?= e($more) ?>"<?= ext($more) ?>>Know more about BRIX</a>
    </div>
  </div>
  <div class="player rv" id="player" data-video="<?= e($first['youtube']) ?>">
    <button type="button" class="poster" aria-label="Play: <?= e($first['title']) ?>">
      <img src="https://i.ytimg.com/vi/<?= e(rawurlencode($first['youtube'])) ?>/hqdefault.jpg" alt="" loading="lazy">
      <span class="play"><?= icon('play') ?></span>
    </button>
  </div>
</div></section>
<?php endif; ?>

<section id="switching" class="band"><div class="wrap split mid">
  <div class="rv">
    <p class="eyebrow"><?= e($c['switching']['eyebrow']) ?></p>
    <h2><?= rich($c['switching']['title']) ?></h2>
    <p class="sub"><?= e($c['switching']['text']) ?></p>
  </div>
  <div class="actions rv"><a class="btn solid" href="#compare"><?= e($c['switching']['button']) ?><?= icon('down') ?></a><?= $moreLink ?></div>
</div></section>

<section id="pricing"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><?= e($c['pricing']['eyebrow']) ?></p><h2 class="xl"><?= rich($c['pricing']['title']) ?></h2><p class="sub"><?= e($c['pricing']['text']) ?></p></div>
  <div class="cards c3">
    <?php foreach ($c['pricing']['steps'] as $i => [$tag, $title, $text]): ?>
    <article class="card pstep<?= $i === 0 ? ' on' : '' ?> rv"><p class="tag"><?= e($tag) ?></p><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
    <?php endforeach; ?>
  </div>
  <div class="fair rv"><h3><?= e($c['pricing']['fair_title']) ?></h3><p><?= e($c['pricing']['fair_text']) ?></p></div>
  <div class="actions after"><?= $installLink ?><?= $moreLink ?></div>
</div></section>

<section id="compare" class="wash"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><?= e($c['compare']['eyebrow']) ?></p><h2><?= rich($c['compare']['title']) ?></h2><p class="sub"><?= e($c['compare']['text']) ?></p></div>
  <div class="table-wrap rv" tabindex="0" role="region" aria-label="BRIX compared with other bundle apps">
    <table class="compare">
      <thead><tr><td></td><?php foreach ($c['compare']['columns'] as $i => $col): ?><th scope="col"<?= $i === 0 ? ' class="us"' : '' ?>><?= e($col) ?></th><?php endforeach; ?></tr></thead>
      <tbody>
        <?php foreach ($c['compare']['rows'] as $row): ?>
        <tr><th scope="row"><?= e($row[0]) ?></th><td class="us"><?= e($row[1]) ?></td><td><?= e($row[2]) ?></td><td><?= e($row[3]) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p class="swipe" aria-hidden="true">Swipe the table to see every app →</p>
  <p class="fine"><?= e($c['compare']['note']) ?></p>
  <div class="actions after"><?= $installLink ?><?= $moreLink ?></div>
</div></section>

<section id="faq"><div class="wrap narrow">
  <div class="head rv"><p class="eyebrow"><?= e($c['faq']['eyebrow']) ?></p><h2><?= rich($c['faq']['title']) ?></h2></div>
  <div class="faq rv">
    <?php foreach ($c['faq']['items'] as $i => [$q, $a]): ?>
    <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q) ?><?= icon('plus') ?></summary><p><?= e($a) ?></p></details>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="checklist" class="dark cta"><div class="wrap split">
  <div class="rv">
    <h2><?= rich($c['cta']['title']) ?></h2>
    <p class="sub"><?= e($c['cta']['text']) ?></p>
    <div class="actions">
      <a class="btn inv" href="<?= e($install) ?>"<?= ext($install) ?>>Install BRIX</a>
      <a class="btn ghost" href="<?= e($more) ?>"<?= ext($more) ?>>Know more about BRIX</a>
    </div>
  </div>
  <form class="guide rv" id="guideForm" method="post" action="api/checklist.php" novalidate data-sending="<?= e($form['sending']) ?>" data-error="<?= e($form['error']) ?>" data-done="<?= e($form['done_text']) ?>">
    <div class="guide-fields"<?= $result === 'sent' ? ' hidden' : '' ?>>
      <h3><?= e($form['title']) ?></h3>
      <p class="guide-sub"><?= e($form['text']) ?></p>
      <label for="gEmail"><?= e($form['label']) ?></label>
      <input id="gEmail" name="email" type="email" autocomplete="email" maxlength="150" placeholder="<?= e($form['placeholder']) ?>" required aria-describedby="gErr">
      <div class="trap" aria-hidden="true"><label for="gBot">Leave this empty</label><input id="gBot" name="bot_check" tabindex="-1" autocomplete="off"></div>
      <input type="hidden" name="_token" value="<?= e($csrf) ?>">
      <p class="err" id="gErr" role="alert"><?= $result === 'error' ? e($form['error']) : ($result === 'invalid' ? 'Please enter a valid email, like you@yourstore.com.' : '') ?></p>
      <button class="btn solid full" type="submit" id="gSend"><?= e($form['button']) ?></button>
      <p class="g-fine"><?= e($form['privacy_note']) ?> <a href="<?= e($form['privacy'][1]) ?>"><?= e($form['privacy'][0]) ?></a></p>
    </div>
    <div class="guide-done" role="status"<?= $result === 'sent' ? '' : ' hidden' ?>>
      <span class="done-ic"><?= icon('check') ?></span>
      <h3><?= e($form['done_title']) ?></h3>
      <p id="gDone"><?= e(sprintf($form['done_text'], 'you')) ?></p>
    </div>
  </form>
</div></section>

</main>

<footer class="foot"><div class="wrap foot-in">
  <p><img src="<?= e(asset('img/brix-logo-light.png')) ?>" alt="BRIX" width="76" height="22"><span><?= e($c['footer']['copy']) ?></span></p>
  <nav aria-label="Footer"><?php foreach ($c['footer']['links'] as $i => [$label, $href]): ?><?= $i ? '<span aria-hidden="true">·</span>' : '' ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach; ?></nav>
</div></footer>
</body>
</html>
