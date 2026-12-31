<?php
/**
 * A feature page. Expects $c (includes/content.php), $slug and $offer (this page's entry in $c['offers']),
 * $csrf, $answers and $picks (the free setup plan) and $result (the expert form) from index.php.
 */
declare(strict_types=1);

if (!defined('BRIX_OF')) {
    http_response_code(404);
    exit;
}

$install = (string) of_config('install_url');
$canonical = rtrim((string) of_config('site_url'), '/') . '/' . $slug;
$hero = $c['hero'];
$pl = $c['planner'];
$form = $c['cta']['form'];
$meta = $offer['meta'];
$ai = $offer['ai'];
// This page's own questions first, then the ones every page shares.
$faq = array_merge($offer['faq']['items'], $c['faq']['items']);
// The footer links to this page, to sections on it and to the Privacy Policy and Terms, never to the other feature pages.
$footLinks = [
    ...array_values(array_filter($c['footer']['links'], static fn($l) => $l[1][0] === '#' || $l[1] === $slug)),
    ...$c['footer']['legal'],
];

$installBtn = static fn(string $label = 'Install BRIX', string $style = 'solid'): string
    => '<a class="btn ' . $style . '" href="' . e($install) . '"' . ext($install) . '>' . e($label) . '</a>';
$planBtn = static fn(string $style = 'line'): string
    => '<a class="btn ' . $style . '" href="#setup-plan">Set up my free plan</a>';
// A feature page's address; this page's own offer section when it is the page being shown.
$offerLink = static fn(string $page): string => $page === $slug ? '#offer' : page_url($page);

// What the page's script needs for the free setup plan.
$planData = [
    'catalog' => $pl['catalog'],
    'scores'  => $pl['scores'],
    'pages'   => array_map(static fn($k) => $offerLink($k), array_combine(array_keys($c['offers']), array_keys($c['offers']))),
    'here'    => $pl['here'],
    'see'     => $pl['see'],
    'current' => $slug,
    'unlocked' => $unlocked,
];
$faqLd = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(static fn($q) => [
        '@type' => 'Question',
        'name' => $q[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]],
    ], $faq),
];
$json = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;

// One form field: label, input and its error line. A field the server refused shows its message.
$field = static function (string $name, string $id, string $type, string $auto, int $max, bool $required, string $extra = '') use ($form, $result): string {
    $label = e($form[$name]) . ($required ? '' : ' <span class="opt">(' . e($form['optional']) . ')</span>');
    $bad = $result === $name;
    return '<div class="f"><label for="' . $id . '">' . $label . '</label>'
        . '<input id="' . $id . '" name="' . $name . '" type="' . $type . '" autocomplete="' . $auto . '" maxlength="' . $max . '"'
        . ($required ? ' required' : '') . $extra . ' aria-describedby="' . $id . 'Err"' . ($bad ? ' aria-invalid="true"' : '') . '>'
        . '<p class="err" id="' . $id . 'Err">' . ($bad ? e($form['errors'][$name]) : '') . '</p></div>';
};
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<script async src="/assets/gtm.js"></script>
<script async src="/assets/clarity.js"></script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<meta property="og:description" content="<?= e($meta['description']) ?>">
<meta property="og:image" content="https://bundles.thebrix.io/assets/og-image.png">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0a0a0a">
<link rel="icon" type="image/png" href="<?= e(asset('img/favicon.png')) ?>">
<link rel="preload" href="<?= e(OF_WEB) ?>assets/fonts/poppins-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(OF_WEB) ?>assets/fonts/poppins-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<script type="application/ld+json"><?= json_encode($faqLd, $json) ?></script>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'BRIX', 'item' => 'https://bundles.thebrix.io/'], ['@type' => 'ListItem', 'position' => 2, 'name' => $meta['title'], 'item' => $canonical]]], $json) ?></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</head>
<body>
<svg width="0" height="0" class="sprite" aria-hidden="true">
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></symbol>
  <symbol id="i-lock" viewBox="0 0 24 24"><path d="M5.5 11h13v9.5h-13zM8.5 11V8a3.5 3.5 0 0 1 7 0v3"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-truck" viewBox="0 0 24 24"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7M7 19a2 2 0 1 0 0-.01M17 19a2 2 0 1 0 0-.01"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8zM19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/></symbol>
</svg>
<a class="skip" href="#main">Skip to content</a>

<header class="top"><div class="wrap top-in">
  <a class="logo" href="<?= e(SITE_WEB) ?>"><img src="<?= e(asset('img/brix-logo-light.png')) ?>" alt="BRIX home" width="90" height="26"></a>
  <p class="top-msg"><?= e($c['topbar']) ?></p>
  <div class="top-cta">
    <a class="btn ghost sm" href="#setup-plan"><span>Set up my<span class="xl"> free</span> plan</span></a>
    <a class="btn inv sm" href="<?= e($install) ?>"<?= ext($install) ?>>Install BRIX</a>
  </div>
</div></header>

<main id="main">

<section id="offer" class="wash offer"><div class="wrap">
  <div class="split">
    <div class="rv">
      <p class="eyebrow"><?= e($offer['eyebrow']) ?></p>
      <h1><?= rich($offer['title']) ?></h1>
      <p class="sub"><?= e($offer['text']) ?></p>
      <div class="example"><p class="lbl">Example</p><p><?= e($offer['example']) ?></p></div>
    </div>
    <div class="rv"><?php $demoLabel = $offer['demo_label']; require OF_ROOT . '/includes/demos/' . $offer['demo'] . '.php'; ?></div>
  </div>
  <div class="cards c<?= count($offer['cards']) ?> after">
    <?php foreach ($offer['cards'] as [$title, $text, $link]): ?>
    <article class="card rv"><h3><?= e($title) ?></h3><p><?= e($text) ?></p><?php if ($link !== ''): ?><a class="more" href="<?= e($offerLink($link)) ?>"><?= e($pl['see']) ?><?= icon('arrow') ?></a><?php endif; ?></article>
    <?php endforeach; ?>
  </div>
  <div class="actions after"><?= $installBtn() ?><?= $planBtn() ?></div>
</div></section>

<section id="setup-plan"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><?= e($pl['eyebrow']) ?></p><h2><?= rich($pl['title']) ?></h2><p class="sub"><?= e($pl['text']) ?></p></div>
  <div class="plan">
    <form class="qs rv" id="planForm" method="get" action="<?= e(page_url($slug)) ?>#setup-plan">
      <?php foreach ($pl['questions'] as $key => $q): ?>
      <fieldset class="q">
        <legend><?= e($q['label']) ?></legend>
        <div class="chips">
          <?php foreach ($q['options'] as $val => $label):
              $on = $q['multi'] ? in_array($val, $answers['types'], true) : $answers[$key] === $val; ?>
          <label class="chip"><input type="<?= $q['multi'] ? 'checkbox' : 'radio' ?>" name="<?= e($key . ($q['multi'] ? '[]' : '')) ?>" value="<?= e($val) ?>"<?= $on ? ' checked' : '' ?>><?= icon('check') ?><?= e($label) ?></label>
          <?php endforeach; ?>
        </div>
      </fieldset>
      <?php endforeach; ?>
      <button class="btn solid nojs" type="submit"><?= e($pl['show']) ?></button>
    </form>

    <?php $locked = $picks && !$unlocked; // Answered, but the expert form not sent yet: the offers show blurred. ?>
    <div class="res rv<?= $locked ? ' locked' : '' ?>" id="planResult">
      <h3><?= e($pl['result_title']) ?></h3>
      <div aria-live="polite">
        <p class="res-empty"<?= $picks ? ' hidden' : '' ?>><?= e($pl['result_empty']) ?></p>
        <div class="res-box">
        <ol class="picks"<?= $picks ? '' : ' hidden' ?><?= $locked ? ' inert aria-hidden="true"' : '' ?>>
          <?php foreach ($picks as $n => $k): [$name, $text, $page] = $pl['catalog'][$k]; ?>
          <li class="pick"><span class="n"><?= $n + 1 ?></span><div><b><?= e($name) ?></b><p><?= e($text) ?></p><a href="<?= e($offerLink($page)) ?>"><?= e($page === $slug ? $pl['here'] : $pl['see']) ?><?= icon('arrow') ?></a></div></li>
          <?php endforeach; ?>
        </ol>
        <div class="res-lock" id="planLock"<?= $locked ? '' : ' hidden' ?>><span class="lk"><?= icon('lock') ?></span><b><?= e($pl['lock_title']) ?></b><p><?= e($pl['lock_text']) ?></p></div>
        </div>
      </div>
      <a class="btn solid full" href="#talk" id="planTalk"<?= $locked ? '' : ' hidden' ?>><?= e($pl['result_button']) ?></a>
    </div>
  </div>
</div></section>
<script type="application/json" id="planData"><?= json_encode($planData, $json) ?></script>

<section class="hero" id="overview"><div class="wrap hero-grid">
  <div class="hero-copy rv">
    <p class="eyebrow"><?= e($hero['eyebrow']) ?></p>
    <h2><?= rich($hero['title']) ?></h2>
    <p class="lead"><?= e($hero['lead']) ?></p>
    <div class="actions"><?= $installBtn() ?><?= $planBtn() ?></div>
    <p class="facts"><?= e($hero['facts']) ?></p>
  </div>
  <div class="hero-side rv"><?php $demoLabel = $hero['demo_label']; require OF_ROOT . '/includes/demos/tour.php'; ?></div>
</div></section>

<section id="ai" class="dark ai"><div class="wrap ai-grid">
  <div class="rv">
    <h2><?= rich($c['ai']['title']) ?></h2>
    <p class="sub"><?= e($ai['text']) ?></p>
    <div class="actions"><?= $installBtn('Install BRIX', 'inv') ?></div>
  </div>
  <div class="rv"><?php $demoLabel = $ai['demo_label']; require OF_ROOT . '/includes/demos/ai.php'; ?></div>
</div></section>

<section id="pricing"><div class="wrap">
  <div class="head rv"><p class="eyebrow"><?= e($c['pricing']['eyebrow']) ?></p><h2 class="xl"><?= rich($c['pricing']['title']) ?></h2><p class="sub"><?= e($c['pricing']['text']) ?></p></div>
  <div class="cards c3">
    <?php foreach ($c['pricing']['steps'] as $i => [$tag, $title, $text]): ?>
    <article class="card pstep<?= $i === 0 ? ' on' : '' ?> rv"><p class="tag"><?= e($tag) ?></p><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
    <?php endforeach; ?>
  </div>
  <div class="fair rv"><h3><?= e($c['pricing']['fair_title']) ?></h3><p><?= e($c['pricing']['fair_text']) ?></p></div>
  <div class="actions after"><?= $installBtn('Install BRIX for free') ?><?= $planBtn() ?></div>
</div></section>

<section id="faq" class="wash"><div class="wrap narrow">
  <div class="head rv"><p class="eyebrow"><?= e($c['faq']['eyebrow']) ?></p><h2><?= rich($offer['faq']['title']) ?></h2></div>
  <div class="faq rv">
    <?php foreach ($faq as $i => [$q, $a]): ?>
    <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q) ?><?= icon('plus') ?></summary><p><?= e($a) ?></p></details>
    <?php endforeach; ?>
  </div>
</div></section>

<section id="talk" class="dark cta"><div class="wrap split">
  <div class="rv">
    <h2><?= rich($c['cta']['title']) ?></h2>
    <p class="sub"><?= e($offer['cta']) ?></p>
    <div class="actions"><?= $installBtn('Install BRIX for free', 'inv') ?></div>
  </div>
  <form class="xform rv" id="talkForm" method="post" action="<?= e(OF_WEB . 'api/expert.php') ?>" novalidate
        data-sending="<?= e($form['sending']) ?>" data-error="<?= e($form['error']) ?>" data-done="<?= e($form['done_text']) ?>"
        data-errors="<?= e(json_encode($form['errors'], $json)) ?>">
    <div class="x-fields"<?= $result === 'sent' ? ' hidden' : '' ?>>
      <h3><?= e($form['title']) ?></h3>
      <p class="x-sub"><?= e($form['text']) ?></p>
      <?= $field('name', 'xName', 'text', 'name', 100, true) ?>
      <?= $field('phone', 'xPhone', 'tel', 'tel', 30, true) ?>
      <?= $field('email', 'xEmail', 'email', 'email', 150, true) ?>
      <?= $field('site', 'xSite', 'text', 'url', 200, false, ' inputmode="url" placeholder="' . e($form['site_hint']) . '"') ?>
      <div class="trap" aria-hidden="true"><label for="xBot">Leave this empty</label><input id="xBot" name="bot_check" tabindex="-1" autocomplete="off"></div>
      <input type="hidden" name="_token" value="<?= e($csrf) ?>">
      <input type="hidden" name="page" value="<?= e($slug) ?>">
      <input type="hidden" name="types" id="xTypes" value="<?= e(implode(',', $answers['types'])) ?>">
      <input type="hidden" name="buy" id="xBuy" value="<?= e($answers['buy']) ?>">
      <input type="hidden" name="goal" id="xGoal" value="<?= e($answers['goal']) ?>">
      <p class="plan-note" id="xPlan"<?= $picks ? '' : ' hidden' ?>><?= icon('check') ?><?= e($form['plan_note']) ?></p>
      <p class="err" id="xErr" role="alert"><?= $result === 'error' ? e($form['error']) : '' ?></p>
      <button class="btn solid full" type="submit" id="xSend"><?= e($form['button']) ?></button>
      <p class="x-fine"><?= e($form['privacy_note']) ?> <a href="<?= e(page_url('privacy')) ?>"><?= e($form['privacy_link']) ?></a></p>
    </div>
    <div class="x-done" role="status"<?= $result === 'sent' ? '' : ' hidden' ?>>
      <span class="done-ic"><?= icon('check') ?></span>
      <h3><?= e($form['done_title']) ?></h3>
      <p id="xDone"><?= e(sprintf($form['done_text'], 'you')) ?></p>
      <a class="btn line" href="#setup-plan" id="xSeePlan"<?= $picks ? '' : ' hidden' ?>><?= e($form['done_plan']) ?></a>
    </div>
  </form>
</div></section>

</main>

<footer class="foot"><div class="wrap foot-in">
  <p><img src="<?= e(asset('img/brix-logo-light.png')) ?>" alt="BRIX" width="76" height="22"><span><?= e($c['footer']['copy']) ?></span></p>
  <nav aria-label="Footer"><?php foreach ($footLinks as $i => [$label, $to]): ?><?= $i ? '<span aria-hidden="true">·</span>' : '' ?><a href="<?= e($to[0] === '#' ? $to : $offerLink($to)) ?>"><?= e($label) ?></a><?php endforeach; ?></nav>
</div></footer>
</body>
</html>
