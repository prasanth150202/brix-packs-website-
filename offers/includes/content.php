<?php
/**
 * The words on the feature pages (/bundle, /packs, /fbt and /upsell), from the
 * "Features landing page packs, bundles, upsells + lead finder" document.
 * In a heading, <em>…</em> sets words in the slanted serif.
 * Every page shows the same top bar, hero, free setup plan, Brix AI band, pricing, FAQ and closing form;
 * only the offer section (in 'offers') changes from page to page.
 */
declare(strict_types=1);

if (!defined('BRIX_OF')) {
    http_response_code(404);
    exit;
}

return [
    'topbar' => 'Brix · Packs, bundles & upsells for Shopify · Free to install',

    'hero' => [
        'eyebrow' => 'Shopify bundle app · free to install',
        'title'   => 'Packs, bundles and upsells for Shopify, <em>in one app</em>',
        'lead'    => 'Brix gives you the three offers that raise average order value: bundles, packs and upsells. Set up in minutes, with no code.',
        'facts'   => 'Free to install · No results, no pay · No code needed',
        'demo_label' => 'Animation: a quick tour of Brix. A shopper picks the 2-pack, a three-product kit drops from $70 to $59.50, and a $12 cart add-on unlocks free shipping.',
    ],

    // The row of buttons under the hero. Each page's own button comes from 'offers' below.
    'pricing_pill' => 'Pricing',

    // "Free setup plan": the lead finder. Answers are scored with 'scores'; the three highest offers are shown.
    'planner' => [
        'eyebrow' => 'Free setup plan',
        'title'   => 'What do you sell? <em>We will pick the offers that fit.</em>',
        'text'    => 'Choose everything that applies. Brix picks the three offers most likely to raise your order value.',
        'questions' => [
            'types' => [
                'label'   => '1. What type of products do you sell? (choose all that apply)',
                'multi'   => true,
                'options' => [
                    'beauty'      => 'Skincare and beauty',
                    'fashion'     => 'Fashion and apparel',
                    'food'        => 'Food and gifting',
                    'supplements' => 'Supplements and consumables',
                    'home'        => 'Home and lifestyle',
                    'other'       => 'Something else',
                ],
            ],
            'buy' => [
                'label'   => '2. How do shoppers usually buy?',
                'multi'   => false,
                'options' => ['one' => 'Mostly 1 item', 'more' => 'Often 2 or more items'],
            ],
            'goal' => [
                'label'   => '3. Do you run a free-shipping or free-gift goal today?',
                'multi'   => false,
                'options' => ['yes' => 'Yes', 'no' => 'No'],
            ],
        ],
        'result_title' => 'Your top 3 offers',
        'result_empty' => 'Answer the three questions and your top 3 offers appear here.',
        'show'         => 'Show my top 3 offers', // Only seen when the page's script does not run.
        'result_button' => 'Get this plan from a Brix expert',
        'here'         => 'On this page',
        'see'          => 'See how it works',

        // The offers the plan can pick: name, what it is, and the page that shows it.
        'catalog' => [
            'qty'     => ['Quantity breaks', 'Buy 2 save 10%, buy 3 save 15%, with a “most popular” tier highlighted.', 'packs'],
            'weight'  => ['Packs by weight or quantity', 'Sell 250 g, 500 g and 1 kg, or 6, 12 and 24 units.', 'packs'],
            'bundle'  => ['Product bundle', 'A fixed set at one price, on the product page or a combo page.', 'bundle'],
            'builder' => ['Bundle builder', 'Shoppers pick any 4 items for $48 and fill the box themselves.', 'bundle'],
            'fbt'     => ['Frequently bought together', 'AI-picked add-ons, pre-ticked with one total price.', 'fbt'],
            'cart'    => ['Cart upsell', 'A slider says “Add $8 more to unlock 10% off”.', 'upsell'],
            'bar'     => ['Progress bar', '“$12 away from free shipping”. Set the goal 20–30% above your AOV.', 'upsell'],
        ],
        // Points each answer gives each offer. Ties go to the offer listed first in 'catalog'.
        // At most two of the three picks come from the same page, so the plan mixes offers.
        'scores' => [
            'types' => [
                'beauty'      => ['bundle' => 3, 'fbt' => 3, 'qty' => 2, 'bar' => 1],
                'fashion'     => ['fbt' => 3, 'bundle' => 3, 'cart' => 2, 'bar' => 1],
                'food'        => ['builder' => 3, 'weight' => 3, 'bar' => 2, 'qty' => 1],
                'supplements' => ['qty' => 3, 'weight' => 2, 'bar' => 2, 'fbt' => 1],
                'home'        => ['bundle' => 3, 'fbt' => 2, 'cart' => 2, 'builder' => 1],
                'other'       => ['qty' => 2, 'fbt' => 2, 'bar' => 2, 'bundle' => 1],
            ],
            'buy' => [
                'one'  => ['qty' => 3, 'fbt' => 2, 'bundle' => 1],
                'more' => ['builder' => 3, 'cart' => 2, 'bundle' => 1, 'bar' => 1],
            ],
            'goal' => [
                'yes' => ['bar' => 4, 'cart' => 1],
                'no'  => ['cart' => 1, 'bar' => 1],
            ],
        ],
    ],

    // One entry per page: its address (the key), button label, search listing and offer section.
    'offers' => [
        'bundle' => [
            'pill' => 'Bundles',
            'meta' => [
                'title'       => 'Shopify bundle app: product bundles and bundle builder | Brix',
                'description' => 'A bundle puts products together at one price, so shoppers buy more in one order. Product bundles and a bundle builder in Brix, free to install. No results, no pay.',
            ],
            'eyebrow' => 'Offer · Bundles',
            'title'   => 'Bundles: sell a set, <em>not a single product</em>',
            'text'    => 'A bundle puts products together at one price. Shoppers skip the choice and buy more in one order.',
            'example' => 'Cleanser $18 + toner $20 + moisturiser $32 = $70. The Glow Kit sells for $59.50 (15% off). A shopper who came for the $18 cleanser leaves with a $59.50 order.',
            'demo'    => 'bundle',
            'demo_label' => 'Animation: Merchant A sells the $18 cleanser on its own, so the order is $18. Merchant B sells the Glow Kit on a combo page, so the same shopper’s order is $59.50.',
            'cards' => [
                ['Product bundle', 'A fixed set at one price, on the product page or a combo page.', ''],
                ['Bundle builder', 'Shoppers pick any 4 items for $48 and fill the box themselves.', ''],
            ],
        ],
        'packs' => [
            'pill' => 'Packs',
            'meta' => [
                'title'       => 'Quantity packs and volume discounts for Shopify | Brix',
                'description' => 'Sell 2 and 3 at a lower price per unit: buy 2 save 10%, buy 3 save 15%, or packs by weight. Quantity packs in Brix, free to install. No results, no pay.',
            ],
            'eyebrow' => 'Offer · Packs',
            'title'   => 'Packs: sell 2 and 3 at a <em>lower price per unit</em>',
            'text'    => 'A pack sells more units of the same product at a better price. One bottle becomes two or three.',
            'example' => 'One bottle is $30. The pack shows 2 for $54 and 3 for $76.50. A shopper who would have paid $30 now pays $54, so the order is 80% bigger.',
            'demo'    => 'packs',
            'demo_label' => 'Animation: one bottle is $30. The shopper picks the 2-pack and the price updates to $54.',
            'cards' => [
                ['Quantity breaks', 'Buy 2 save 10%, buy 3 save 15%, with a “most popular” tier highlighted.', ''],
                ['Packs by weight or quantity', 'Sell 250 g, 500 g and 1 kg, or 6, 12 and 24 units.', ''],
            ],
        ],
        'fbt' => [
            'pill' => 'Frequently bought together',
            'meta' => [
                'title'       => 'Frequently bought together for Shopify | Brix',
                'description' => 'AI-picked add-ons on the product and cart pages, pre-ticked with one total price. Frequently bought together in Brix, free to install. No results, no pay.',
            ],
            'eyebrow' => 'Offer · Frequently bought together',
            'title'   => 'Frequently bought together: <em>better together, bought together</em>',
            'text'    => 'Brix AI finds products that go well together and recommends them on the product and cart pages, pre-ticked with one total price.',
            'example' => 'A $25 tee page shows $9 socks pre-ticked. One click adds both and the order becomes $34.',
            'demo'    => 'fbt',
            'demo_label' => 'Animation: a $25 tee page shows $9 socks pre-ticked. One click adds both and the order becomes $34.',
            'cards' => [
                ['AI-picked add-ons', 'AI-picked add-ons, pre-ticked with one total price.', ''],
                ['Product and cart pages', 'Brix AI recommends products that complement each other on product and cart pages.', ''],
            ],
        ],
        'upsell' => [
            'pill' => 'Upsells',
            'meta' => [
                'title'       => 'Cart upsells and progress bar for Shopify | Brix',
                'description' => 'Raise the order at the moment of purchase: frequently bought together, cart upsells and a free-shipping progress bar in Brix, free to install. No results, no pay.',
            ],
            'eyebrow' => 'Offer · Upsells',
            'title'   => 'Upsells: raise the order at <em>the moment of purchase</em>',
            'text'    => 'An upsell offers one more item or a reward while the shopper is already buying, on the product page and in the cart.',
            'example' => 'A $25 tee page shows $9 socks pre-ticked. One click adds both and the order becomes $34.',
            'demo'    => 'upsell',
            'demo_label' => 'Animation: a cart drawer shows the shopper is $12 away from free shipping. They add a $12 cap from the upsell slider and free shipping unlocks.',
            'cards' => [
                ['Frequently bought together', 'AI-picked add-ons, pre-ticked with one total price.', 'fbt'],
                ['Cart upsell', 'A slider says “Add $8 more to unlock 10% off”.', ''],
                ['Progress bar', '“$12 away from free shipping”. Set the goal 20–30% above your AOV.', ''],
            ],
        ],
    ],

    // Under each offer: links to the other three pages.
    'others' => [
        'eyebrow' => 'More offers in Brix',
        'title'   => 'Bundles, packs and upsells, <em>in one app</em>',
        'link'    => 'See how it works',
    ],

    'ai' => [
        'title' => 'Built with <em>Brix AI</em>',
        'text'  => 'Type “2-pack at 10% off” and Brix AI builds the offer. Works for bundles, packs and upsells. No code.',
        'prompt' => '2-pack at 10% off',
        'demo_label' => 'Animation: a merchant types “2-pack at 10% off” and Brix AI builds a draft offer to review: Glow Serum, 2 bottles, save 10%, $54.',
    ],

    // Free for the first 20 Brix orders (confirmed by the BRIX team; the document said 200 in two places).
    'pricing' => [
        'eyebrow' => 'Pricing',
        'title'   => 'Free to use. <em>No results, no pay.</em>',
        'text'    => 'Brix is free to install and has no monthly fee. If Brix brings you fewer than 20 orders, you pay nothing.',
        'steps' => [
            ['Step 1', 'Install for $0', 'No monthly plan. Add the Brix button to your store and start selling.'],
            ['Step 2', 'First 20 Brix orders: no commission', 'Brix-button orders are free until you have proof it works.'],
            ['Step 3', 'After 20, a small commission', 'We charge only on orders from shoppers who click the Brix button and buy.'],
        ],
        'fair_title' => 'The Brix button keeps it fair',
        'fair_text'  => 'Shoppers who click the Brix button and buy from it are the only orders we take a commission on. Every other sale on your store stays 100% yours.',
    ],

    'faq' => [
        'eyebrow' => 'FAQ',
        'title'   => 'Questions about <em>Shopify bundle apps</em>',
        'items' => [
            ['What is the best bundle app for Shopify?', 'The best one fits how your shoppers buy. Brix covers quantity packs, product bundles, a mix-and-match builder, frequently bought together, cart upsells and a progress bar in one app, and it is free to install.'],
            ['Is Brix free to use?', 'Brix is free to install. No results, no pay: if Brix brings you fewer than 20 orders you pay nothing, and commission applies only to Brix-button orders after your first 20.'],
            ['What is the difference between a pack and a bundle?', 'A pack sells more units of one product at a lower unit price. A bundle combines different products at one price.'],
            ['Do I need to code to use Brix?', 'No. Brix adds offers to your theme without code, and Brix AI builds an offer from a plain-language prompt.'],
            ['What is the Brix button?', 'A button on your store that shoppers click to see your offer. Orders that come through it are the only ones we charge on.'],
        ],
    ],

    'cta' => [
        'title' => 'Ready to raise your <em>average order value?</em>',
        'text'  => 'Install Brix free and launch your first pack, bundle or upsell today. No results, no pay.',
        'form' => [
            'title'       => 'Want help choosing? Talk to a Brix expert',
            'text'        => 'Tell us about your store. We reply with the offers that fit.',
            'name'        => 'Your name',
            'phone'       => 'Phone number',
            'email'       => 'Work email',
            'site'        => 'Store website',
            'site_hint'   => 'https://yourstore.com',
            'optional'    => 'optional',
            'button'      => 'Talk to a Brix expert',
            'sending'     => 'Sending your details…',
            'plan_note'   => 'Your free setup plan answers are sent too.',
            'done_title'  => 'Thank you',
            'done_text'   => 'A Brix expert will reply to %s with the offers that fit your store.',
            'error'       => 'We could not send this just now. Please try again in a minute.',
            'errors' => [
                'name'  => 'Please enter your name.',
                'phone' => 'Please enter a valid phone number.',
                'email' => 'Please enter a valid email, like you@yourstore.com.',
                'site'  => 'Please enter a valid website, like yourstore.com.',
            ],
        ],
    ],

    'footer' => [
        'copy' => '© 2026 BRIX by DF Technologies',
        // [label, page] — a page key from 'offers', or '#pricing'.
        'links' => [
            ['Shopify bundle app', 'bundle'],
            ['Quantity packs', 'packs'],
            ['Frequently bought together', 'fbt'],
            ['Cart upsells', 'upsell'],
            ['Pricing', '#pricing'],
        ],
    ],
];
