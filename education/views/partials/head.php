<?php
$meta    = config('meta', []);
$pageUrl = (string) config('page_url', '');

$structuredData = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'Article',
            'headline'    => 'How to increase average order value on Shopify - without buying more traffic',
            'description' => 'Product bundles, quantity packs, bundle builder, frequently bought together, free-shipping bars and cart upsells, explained with before/after store flows and an AOV calculator.',
            'inLanguage'  => 'en',
            'author'      => ['@type' => 'Organization', 'name' => config('brand')],
            'publisher'   => ['@type' => 'Organization', 'name' => config('company')],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn ($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $c['faq']),
        ],
    ],
];
if ($pageUrl !== '') {
    $structuredData['@graph'][0]['url'] = $pageUrl;
}
?>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<?php if ($pageUrl !== ''): ?>
<link rel="canonical" href="<?= e($pageUrl) ?>">
<meta property="og:url" content="<?= e($pageUrl) ?>">
<?php endif; ?>
<meta property="og:type" content="article">
<meta property="og:title" content="<?= e($meta['og_title']) ?>">
<meta property="og:description" content="<?= e($meta['og_description']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#ffffff">
<link rel="icon" type="image/png" href="<?= e(asset('favicon.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Inter+Tight:wght@500;600&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Caveat:wght@600&display=swap" rel="stylesheet">
<script>document.documentElement.classList.add('js')</script>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
</head>
