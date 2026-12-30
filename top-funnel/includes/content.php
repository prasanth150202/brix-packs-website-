<?php
/**
 * The words on the Shopify bundles tutorial page, from "Brix Bundles top-funnel AOV landing page".
 * Edit them here; includes/page.php lays them out.
 * In headings, <em>…</em> sets words in the slanted serif. Everything else is plain text.
 */
declare(strict_types=1);

if (!defined('BRIX_TF')) {
    http_response_code(404);
    exit;
}

return [
    'meta' => [
        'title'       => 'How to Sell Bundles on Shopify: Packs, Bundles & Upsells | Brix',
        'description' => 'A hands-on Shopify bundles tutorial: set up quantity breaks, mix-and-match bundles, frequently bought together and cart upsells, then switch them on with Brix. No results, no pay.',
    ],

    'topbar' => 'Learn it here, launch it in Brix · No results, no pay',

    'hero' => [
        'eyebrow' => 'Shopify bundles tutorial · free guide',
        'title'   => 'How to sell bundles on Shopify: packs, bundles and upsells that make buying more <em>the obvious choice</em>',
        'lead'    => 'A hands-on tutorial for Shopify merchants. Learn the 4 offers that raise order value, see each one before and after, then switch it on in your store in minutes.',
        'start'   => 'Start the tutorial',
        'facts'   => '4 lessons · 8-minute read · Set up with no code · No results, no pay',
        'note'    => 'tap a pack',
        'card'    => [
            'label'   => 'Example product page',
            'product' => 'Glow Serum · 30 ml',
            'tiers'   => [
                ['name' => '1 bottle', 'extra' => '', 'badge' => '', 'price' => 30.00],
                ['name' => '2 bottles', 'extra' => 'save 10%', 'badge' => 'Most popular', 'price' => 54.00],
                ['name' => '3 bottles', 'extra' => 'save 15% + free gift', 'badge' => '', 'price' => 76.50],
            ],
            'picked'  => 1, // the tier selected when the page opens (0 = first)
            'button'  => 'Add to cart',
        ],
    ],

    'stats' => [
        ['No results, no pay', 'under 20 Brix orders = $0'],
        ['Commission after 20', 'only on Brix-button orders'],
        ['6 offer types', 'in one app'],
        ['Brix AI', 'builds offers from a prompt'],
    ],

    'what' => [
        'eyebrow' => 'What',
        'title'   => 'What are Shopify bundles, quantity packs <em>and upsells?</em>',
        'cards'   => [
            ['Bundle', 'Two or more different products sold together as one offer, usually at a small saving. Example: cleanser + serum + SPF as a routine.'],
            ['Quantity pack', 'More of the same product at a lower price per unit. Example: buy 2, save 10%; buy 3, save 15%.'],
            ['Upsell & cross-sell', 'An extra offer shown while the shopper is buying: a bigger option (upsell) or a related add-on (cross-sell).'],
        ],
        'button'  => 'Why shoppers say yes',
    ],

    'why' => [
        'eyebrow' => 'Why',
        'title'   => 'Why shoppers buy more <em>when you bundle</em>',
        'text'    => 'A good bundle isn\'t a discount trick. It answers the question the shopper already has: “What else do I need with this?”',
        'button'  => 'See if it fits your store',
        'reasons' => [
            ['It feels like better value', 'A “complete routine” feels worth more than three separate items.'],
            ['It makes the choice easier', 'One ready-made set beats comparing ten product pages.'],
            ['It rewards a goal', 'Free shipping or a free gift gives a clear reason to add one more.'],
        ],
    ],

    'who' => [
        'eyebrow' => 'Who',
        'title'   => 'Who should use <em>bundles and packs?</em>',
        'cards'   => [
            ['Consumables', 'Skincare, supplements, coffee, pet food: packs and refills.'],
            ['Fashion & kidswear', 'Complete-the-look sets, twinning outfits, multipacks.'],
            ['Gifting & festive stores', 'Hampers and build-your-own boxes.'],
            ['New Shopify stores', 'Lift revenue per order before scaling ad spend.'],
        ],
    ],

    'lessons' => [
        'eyebrow' => 'How it works · the tutorial',
        'title'   => '4 lessons: set up the offers that <em>grow order value</em>',
        'items'   => [
            [
                'id'     => 'lesson-1',
                'title'  => 'How to set up quantity breaks on Shopify',
                'steps'  => [
                    'Choose a product people re-buy or use daily.',
                    'Offer 3 tiers: 1, 2 and 3 units.',
                    'Give the middle tier the best story (“Most popular”).',
                    'Keep the step-up saving clear: 10% then 15%.',
                ],
                'button' => 'Create quantity packs free',
                'demo'   => 'packs',
                'demo_label' => 'Animation: a shopper switches from 1 bottle to the 2-pack.',
            ],
            [
                'id'     => 'lesson-2',
                'title'  => 'How to build a mix-and-match bundle',
                'steps'  => [
                    'Pick 2–3 collections that go together.',
                    'Set the box size: choose 3, get 10% off; choose 5, get 20% off.',
                    'Show the box filling up as shoppers add items.',
                    'Put it on a dedicated combo page for ad traffic.',
                ],
                'button' => 'Build your first box free',
                'demo'   => 'box',
                'demo_label' => 'Animation: a build-your-own box fills up and the discount unlocks at 3 items.',
            ],
            [
                'id'     => 'lesson-3',
                'title'  => 'How to add “frequently bought together”',
                'steps'  => [
                    'Look at which products already sell in the same orders.',
                    'Show 1–2 add-ons right under Add to cart.',
                    'Pre-tick them, with one total price.',
                    'Rotate pairs every month based on results.',
                ],
                'button' => 'Add frequently bought together',
                'demo'   => 'fbt',
                'demo_label' => 'Animation: a serum page with sunscreen pre-ticked as an add-on.',
            ],
            [
                'id'     => 'lesson-4',
                'title'  => 'How to use a free-shipping bar and cart upsells',
                'steps'  => [
                    'Set the free-shipping goal 20–30% above your average order.',
                    'Show progress in the cart: “$12 away from free shipping”.',
                    'Suggest one item that closes the gap.',
                    'Make it one click, no page change.',
                ],
                'button' => 'Turn on cart offers free',
                'demo'   => 'cart',
                'demo_label' => 'Animation: the cart progress bar fills and an add-on unlocks free shipping.',
            ],
        ],
    ],

    'steps' => [
        'eyebrow' => 'From lesson to live',
        'title'   => 'From first offer to <em>first sale</em> in 3 steps',
        'cards'   => [
            ['01', 'Describe your offer', 'Tell Brix AI what you want — “2-pack at 10% off” — and it builds it.'],
            ['02', 'Match your store', 'Adjust colors and text so the offer looks native to your theme.'],
            ['03', 'Go live and track', 'Publish, then watch order value and which offers sell.'],
        ],
        'note'    => 'No code needed',
    ],

    'features' => [
        'eyebrow' => 'Features',
        'title'   => 'Every offer from this tutorial, <em>in one app</em>',
        'cards'   => [
            ['Bundle builder', 'Shoppers combine products from different collections.'],
            ['Product packs', 'Quantity choices with multi-item savings.'],
            ['Frequently bought together', 'Natural add-ons on the product page.'],
            ['Cart progress bar', 'Progress toward free shipping or a reward.'],
            ['Cart upsells', 'One-click add-ons at the moment of highest intent.'],
            ['Brix AI', 'Sets up bundles, rewards and cart offers from a prompt.'],
        ],
        'button'  => 'See all features on Shopify',
    ],

    'videos' => [
        'eyebrow' => 'Video tutorials',
        'title'   => 'Watch it set up <em>in minutes</em>',
        'button'  => 'Watch on YouTube',
    ],

    'switching' => [
        'eyebrow' => 'Switching?',
        'title'   => 'Already using another <em>bundle app?</em>',
        'text'    => 'See how Brix compares with other bundle apps, then try it with no monthly fee at risk.',
        'button'  => 'See Brix vs other apps',
    ],

    'pricing' => [
        'eyebrow' => 'Pricing',
        'title'   => 'No results, <em>no pay.</em>',
        'text'    => 'Brix only earns when it sells for you. If Brix brings you fewer than 20 orders, you pay nothing. No monthly fee, no setup fee.',
        'steps'   => [
            ['Step 1', 'Install for $0', 'No monthly plan. Add the Brix button to your store and start selling.'],
            ['Step 2', 'First 20 Brix orders: no commission', 'Brix-button orders are free until you have proof it works.'],
            ['Step 3', 'After 20, a small commission', 'We charge only on orders from shoppers who click the Brix button and buy.'],
        ],
        'fair_title' => 'The Brix button is how we keep it fair',
        'fair_text'  => 'Shoppers who click the Brix button and buy from it are the only orders we take a commission on. Every other sale on your store stays 100% yours.',
    ],

    'compare' => [
        'eyebrow' => 'Brix vs other bundle apps',
        'title'   => 'How Brix compares with <em>other Shopify bundle apps</em>',
        'text'    => 'The main difference is how you pay. Most bundle apps charge a monthly fee whether or not they sell. Brix charges only when shoppers buy through the Brix button.',
        'columns' => ['Brix Bundles', 'Kaching Bundles', 'Other monthly-plan apps'],
        'rows'    => [
            ['How you pay', 'Commission on Brix-button orders only', 'Monthly plan (paid tiers)', 'Monthly subscription'],
            ['If it brings no sales', '$0. No results, no pay', 'Monthly fee still applies', 'Monthly fee still applies'],
            ['When fees start', 'After 20 Brix-button orders', 'When the free trial ends', 'When the free trial ends'],
            ['What you are charged on', 'Only shoppers who click the Brix button and buy', 'A flat plan, not tied to results', 'A flat plan, not tied to results'],
            ['Bundles, packs and upsells', 'Yes', 'Yes', 'Yes'],
            ['Build offers with AI', 'Yes, describe the offer in a prompt', 'Check listing', 'Varies'],
            ['No code setup', 'Yes', 'Yes', 'Usually'],
        ],
        'note'    => 'Other apps\' details are taken from their public Shopify App Store listings (December 2026). Plans change, so check each listing before you decide.',
    ],

    'faq' => [
        'eyebrow' => 'FAQ',
        'title'   => 'Questions about <em>Shopify bundles</em>',
        'items'   => [
            ['How do I create a bundle on Shopify?', 'Pick products that are bought together, set a bundle price, and show it on the product page or a combo page. A bundle app like Brix does this without code.'],
            ['What is the difference between a bundle and a quantity break?', 'A bundle combines different products. A quantity break discounts more units of the same product.'],
            ['How much discount should a bundle have?', 'Usually 5–20%. Keep the bundle price above your current average order so order value rises.'],
            ['Can shoppers choose what goes in the bundle?', 'Yes, with a mix-and-match bundle builder across collections.'],
            ['Where should I show bundles?', 'On the product page, a dedicated combo page for ad traffic, and in the cart.'],
            ['Do bundles slow down my store?', 'Keep offers to one or two per page and test page speed after installing any app.'],
            ['How does Brix pricing work?', 'No results, no pay. Brix costs $0 to install. If it brings you fewer than 20 orders, you pay nothing. We take a commission only on orders from shoppers who click the Brix button and buy, and only after your first 20 Brix-button orders.'],
            ['What is the Brix button?', 'A button on your store that shoppers click to see your bundle, pack or upsell offer. Orders that come through it are the only ones we charge on.'],
        ],
    ],

    'cta' => [
        'title' => 'You’ve learned the playbook. <em>Now put it on your store.</em>',
        'text'  => 'Launch your first pack, bundle or cart offer today. No results, no pay.',
        'form'  => [
            'title'       => 'Not ready yet? Get the guide by email',
            'text'        => 'The 4 lessons as a checklist, plus one AOV tip a week.',
            'label'       => 'Work email',
            'placeholder' => 'you@yourstore.com',
            'button'      => 'Send me the checklist',
            // Under the button; the link goes to the website's own Privacy Policy, one folder up (privacy.html).
            'privacy_note' => 'We only use your email to send the checklist and the weekly tip.',
            'privacy'      => ['Privacy Policy', '../privacy'],
            'sending'     => 'Sending…',
            'done_title'  => 'Check your inbox',
            'done_text'   => 'Thanks. The BRIX team will email the checklist to %s.',
            'error'       => 'We could not save your email just now. Please try again in a minute.',
        ],
    ],

    'footer' => [
        'copy'  => '© 2026 BRIX by DF Technologies',
        'links' => [
            ['Bundles tutorial', '#top'],
            ['Quantity breaks', '#lesson-1'],
            ['Upsells', '#lesson-4'],
            ['Pricing', '#pricing'],
            // The website's own Privacy Policy and Terms pages, one folder up (privacy.html and terms.html).
            ['Privacy Policy', '../privacy'],
            ['Terms and Conditions', '../terms'],
        ],
    ],
];
