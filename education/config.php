<?php
declare(strict_types=1);

/*
 * Site settings for the BRIX AOV playbook landing page.
 * Change these values; the page content itself lives in app/content.php.
 */
return [
    // Where every "Install free" button points: the BRIX bundles app (ComboForge) on the Shopify App Store.
    'install_url' => 'https://apps.shopify.com/comboforge',

    // Added to every install link. utm_content is set per button from its CTA id (e.g. "hero-install").
    'utm' => [
        'utm_source'   => 'aov-playbook',
        'utm_medium'   => 'landing-page',
        'utm_campaign' => 'aov-guide-2027',
    ],

    // Open the Shopify App Store in a new tab so the guide stays open.
    'install_new_tab' => true,

    // Full public URL of this page once it is live (used for canonical and og:url). Leave empty until then.
    'page_url' => '',

    'brand'   => 'BRIX',
    'company' => 'BRIX by DF Technologies',

    'meta' => [
        'title'          => 'How to Increase Average Order Value on Shopify: 2027 Playbook | BRIX',
        'description'    => 'Learn how to increase average order value on Shopify without buying more traffic: product bundles, quantity packs, bundle builder, frequently bought together, free-shipping bars and cart upsells, with before/after store flows and a free AOV calculator.',
        'og_title'       => 'How to increase average order value on Shopify, without buying more traffic',
        'og_description' => 'Two stores, the same 1,000 visitors. One earns far more per order. The 6 AOV levers, before and after, plus a free AOV calculator.',
    ],
];
