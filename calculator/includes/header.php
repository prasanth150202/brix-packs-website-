<?php
/**
 * Document head and site header.
 * Expects: $page (title, description), $boot (data for calculator.js), $content.
 */
declare(strict_types=1);

if (!defined('BRIX_APP')) {
    http_response_code(404);
    exit;
}

$canonical = config('url') !== '' ? config('url') . '/' : 'https://bundles.thebrix.io/calculator/';
$faqLd = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(fn($f) => [
        '@type'          => 'Question',
        'name'           => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ], $content['faq']),
];
$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <script async src="/assets/gtm.js"></script>
  <script async src="/assets/clarity.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($page['title']) ?></title>
  <meta name="description" content="<?= e($page['description']) ?>">
  <meta property="og:image" content="https://bundles.thebrix.io/assets/og-image.png">
<meta name="twitter:card" content="summary_large_image">
  <script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"WebApplication","name":"BRIX AOV Calculator","url":"https://bundles.thebrix.io/calculator/","applicationCategory":"BusinessApplication","operatingSystem":"Web","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}},{"@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"BRIX","item":"https://bundles.thebrix.io/"},{"@type":"ListItem","position":2,"name":"AOV Calculator","item":"https://bundles.thebrix.io/calculator/"}]}]}</script>
  <meta name="theme-color" content="#ffffff">
  <?php if ($canonical !== ''): ?>
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <?php endif; ?>
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($page['title']) ?>">
  <meta property="og:description" content="<?= e($page['description']) ?>">
  <link rel="icon" type="image/png" href="<?= e(asset('img/favicon.png')) ?>">
  <?php // Same URL as the @font-face src in style.css (no ?v=), so the preload is reused instead of downloaded twice. ?>
  <link rel="preload" href="assets/fonts/poppins-400.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="assets/fonts/poppins-700.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <script type="application/ld+json" nonce="<?= e(csp_nonce()) ?>"><?= json_encode($faqLd, $jsonFlags) ?></script>
  <script type="application/json" id="brix-boot" nonce="<?= e(csp_nonce()) ?>"><?= json_encode($boot, $jsonFlags) ?></script>
  <script src="<?= e(asset('js/calculator.js')) ?>" defer></script>
</head>
<body>
<?php render('partials/icons'); ?>
<a class="skip-link" href="#calculator">Skip to the calculator</a>

<header class="site-header" data-header>
  <div class="wrap site-header__bar">
    <a class="brand" href="./" aria-label="BRIX home">
      <img src="<?= e(asset('img/brix-logo-light.png')) ?>" alt="BRIX" width="90" height="26">
    </a>
    <p class="site-header__tag">Raise your AOV with bundles, packs and cart upsells</p>
    <button class="btn btn--light btn--sm" type="button" data-open-demo>Book a demo</button>
  </div>
</header>

<main id="main">
