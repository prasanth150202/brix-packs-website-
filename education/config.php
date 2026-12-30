<?php
declare(strict_types=1);

/*
 * Site settings for the BRIX AOV playbook landing page.
 * Change these values; the page content itself lives in app/content.php.
 */
return [
    // Where every "Install free" button points: the BRIX bundles app on the Shopify App Store.
    'install_url' => 'https://apps.shopify.com/brix-bundles',

    // Added to every install link. utm_content is set per button from its CTA id (e.g. "hero-install").
    'utm' => [
        'utm_source'   => 'aov-playbook',
        'utm_medium'   => 'landing-page',
        'utm_campaign' => 'aov-guide-2027',
    ],

    // Open the Shopify App Store in a new tab so the guide stays open.
    'install_new_tab' => true,

    // Full public URL of this page once it is live (used for canonical and og:url). Leave empty until then.
    'page_url' => 'https://bundles.thebrix.io/education/',

    'brand'   => 'BRIX',
    'company' => 'BRIX by DF Technologies',

    'meta' => [
        'title'          => 'Increase Shopify Average Order Value: 2027 Playbook | BRIX',
        'description'    => 'Raise average order value on Shopify with bundles, quantity packs, Frequently Bought Together and cart upsells. Includes a free AOV calculator.',
        'og_title'       => 'How to increase average order value on Shopify, without buying more traffic',
        'og_description' => 'Two stores, the same 1,000 visitors. One earns far more per order. The 6 AOV levers, before and after, plus a free AOV calculator.',
    ],
];
