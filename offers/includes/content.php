<?php
/**
 * The words on the feature pages (/bundle, /packs, /fbt and /upsell), from the
 * "Features landing page packs, bundles, upsells + lead finder" document.
 * In a heading, <em>…</em> sets words in the slanted serif.
 * Every page shows the same top bar, hero and free setup plan. After those, a page shows only its own offer:
 * the offer section, the BRIX AI band, the FAQ's first questions and the closing line come from its entry in 'offers'.
 * Pricing, the FAQ's last questions and the expert form are the same on every page.
 */
declare(strict_types=1);

if (!defined('BRIX_OF')) {
    http_response_code(404);
    exit;
}

return [
    'topbar' => 'BRIX · Packs, bundles & upsells for Shopify · Free to install',

    'hero' => [
        'eyebrow' => 'Shopify bundle app · free to install',
        'title'   => 'Packs, bundles and upsells for Shopify, <em>in one app</em>',
        'lead'    => 'BRIX gives you the three offers that raise average order value: bundles, packs and upsells. Set up in minutes, with no code.',
        'facts'   => 'Free to install · No results, no pay · No code needed',
        'demo_label' => 'Animation: a quick tour of BRIX. A shopper picks the 2-pack, a three-product kit drops from $70 to $59.50, and a $12 cart add-on unlocks free shipping.',
    ],

    // "Free setup plan": the lead finder. Answers are scored with 'scores'; the three highest offers are shown.
    'planner' => [
        'eyebrow' => 'Free setup plan',
        'title'   => 'What do you sell? <em>We will pick the offers that fit.</em>',
        'text'    => 'Choose everything that applies. BRIX picks the three offers most likely to raise your order value.',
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
        'result_button' => 'Unlock my top 3 offers', // Goes to the "Talk to a BRIX expert" form; the offers unblur once it is sent.
        'lock_title'    => 'Your top 3 offers are ready',
        'lock_text'     => 'Fill in the short form to see them. A BRIX expert can help you set them up.',
        'here'         => 'On this page',
        'see'          => 'See how it works',

        // The offers the plan can pick: name, what it is, and the page that shows it.
        'catalog' => [
            'qty'     => ['Quantity breaks', 'Buy 2 save 10%, buy 3 save 15%, with a “most popular” tier highlighted.', 'packs'],
            'weight'  => ['Packs by weight or quantity', 'Sell 250 g, 500 g and 1 kg, or 6, 12 and 24 units.', 'packs'],
            'builder' => ['Bundle builder', 'Shoppers pick any 4 items for $48 and fill the box themselves.', 'bundle'],
            'fbt'     => ['Frequently bought together', 'AI-picked add-ons, pre-ticked with one total price.', 'fbt'],
            'cart'    => ['Cart upsell', 'A slider says “Add $8 more to unlock 10% off”.', 'upsell'],
            'bar'     => ['Progress bar', '“$12 away from free shipping”. Set the goal 20–30% above your AOV.', 'upsell'],
        ],
        // Points each answer gives each offer. Ties go to the offer listed first in 'catalog'.
        // At most two of the three picks come from the same page, so the plan mixes offers.
        'scores' => [
            'types' => [
                'beauty'      => ['builder' => 3, 'fbt' => 3, 'qty' => 2, 'bar' => 1],
                'fashion'     => ['fbt' => 3, 'builder' => 3, 'cart' => 2, 'bar' => 1],
                'food'        => ['builder' => 3, 'weight' => 3, 'bar' => 2, 'qty' => 1],
                'supplements' => ['qty' => 3, 'weight' => 2, 'bar' => 2, 'fbt' => 1],
                'home'        => ['builder' => 3, 'fbt' => 2, 'cart' => 2],
                'other'       => ['qty' => 2, 'fbt' => 2, 'bar' => 2, 'builder' => 1],
            ],
            'buy' => [
                'one'  => ['qty' => 3, 'fbt' => 2, 'builder' => 1],
                'more' => ['builder' => 3, 'cart' => 2, 'bar' => 1],
            ],
            'goal' => [
                'yes' => ['bar' => 4, 'cart' => 1],
                'no'  => ['cart' => 1, 'bar' => 1],
            ],
        ],
    ],

    // One entry per page: its address (the key), search listing, offer section, BRIX AI band ('ai'),
    // its own FAQ questions ('faq', shown before the shared ones) and the closing line ('cta').
    // In 'ai', keep 'prompt' short (about 24 characters) so it fits the animation's box on a phone.
    // 'draft' is the offer BRIX AI shows: photo (a file in assets/img/, without .jpg), name, detail and price.
    'offers' => [
        'bundle' => [
            'meta' => [
                'title'       => 'Shopify bundle app: product bundles and bundle builder | BRIX',
                'description' => 'A bundle puts products together at one price, so shoppers buy more in one order. Product bundles and a bundle builder in BRIX, free to install. No results, no pay.',
            ],
            'eyebrow' => 'Offer · Bundles',
            'title'   => 'Bundles: Sell as a combo, <em>not a single product</em>',
            'text'    => 'A bundle puts products together at one price. Shoppers skip the choice and buy more in one order.',
            'example' => 'Cleanser $18 + toner $20 + moisturiser $32 = $70. The Glow Kit sells for $59.50 (15% off). A shopper who came for the $18 cleanser leaves with a $59.50 order.',
            'demo'    => 'bundle',
            'demo_label' => 'Animation: single product versus combo product. Sold on its own, the $18 cleanser makes an $18 order. Sold as the Glow Kit combo, the same shopper’s order is $59.50.',
            'cards' => [
                ['Bundle builder', 'Shoppers pick any 4 items for $48 and fill the box themselves.', ''],
            ],
            'ai' => [
                'text'   => 'Type “Make a skincare bundle” and BRIX AI builds the bundle as a draft for you to review. No code.',
                'prompt' => 'Make a skincare bundle',
                'draft'  => ['img' => 'serum', 'name' => 'The Glow Kit', 'detail' => 'Cleanser, toner, moisturiser · save 15%', 'price' => '$59.50'],
                'demo_label' => 'Animation: a merchant types “Make a skincare bundle” and BRIX AI builds a draft to review: the Glow Kit, cleanser, toner and moisturiser at 15% off, $59.50.',
            ],
            'faq' => [
                'title' => 'Queries regarding <em>Shopify Bundles</em>',
                'items' => [
                    ['What is a product bundle?', 'A group of different products that shoppers buy together at one price, on the product page or a combo page.'],
                    ['Can shoppers choose what goes in the bundle?', 'Yes. With the bundle builder, shoppers pick any 4 items for $48 and fill the box themselves.'],
                    ['How much discount should a bundle have?', 'Usually 5–20%. Keep the bundle price above your current average order so order value rises.'],
                ],
            ],
            'cta' => 'Install BRIX for free and launch your first bundle today. No results, no pay.',
        ],
        'packs' => [
            'meta' => [
                'title'       => 'Quantity packs and volume discounts for Shopify | BRIX',
                'description' => 'Sell 2 and 3 at a lower price per unit: buy 2 save 10%, buy 3 save 15%, or packs by weight. Quantity packs in BRIX, free to install. No results, no pay.',
            ],
            'eyebrow' => 'Offer · Packs',
            'title'   => 'Packs: Sell 2 and 3 at a <em>lower price per unit</em>',
            'text'    => 'A pack sells more units of the same product at a better price. One bottle becomes two or three.',
            'example' => 'One bottle is $30. The pack shows 2 for $54 and 3 for $76.50. A shopper who would have paid $30 now pays $54, so the order is 80% bigger.',
            'demo'    => 'packs',
            'demo_label' => 'Animation: one bottle is $30. The shopper picks the 2-pack and the price updates to $54.',
            'cards' => [
                ['Quantity breaks', 'Buy 2 save 10%, buy 3 save 15%, with a “most popular” tier highlighted.', ''],
                ['Packs by weight or quantity', 'Sell 250 g, 500 g and 1 kg, or 6, 12 and 24 units.', ''],
            ],
            'ai' => [
                'text'   => 'Type “2-pack at 10% off” and BRIX AI builds the pack as a draft for you to review. No code.',
                'prompt' => '2-pack at 10% off',
                'draft'  => ['img' => 'serum', 'name' => 'Glow Serum · 2-pack', 'detail' => '2 bottles · save 10%', 'price' => '$54'],
                'demo_label' => 'Animation: a merchant types “2-pack at 10% off” and BRIX AI builds a draft to review: Glow Serum, 2 bottles, save 10%, $54.',
            ],
            'faq' => [
                'title' => 'Queries regarding <em>Quantity Packs</em>',
                'items' => [
                    ['What is a quantity break?', 'A lower price per unit when a shopper buys more of the same product: buy 2 save 10%, buy 3 save 15%.'],
                    ['What is the difference between a pack and a bundle?', 'A pack sells more units of one product at a lower unit price. A bundle combines different products at one price.'],
                    ['Can I sell packs by weight?', 'Yes. Sell 250 g, 500 g and 1 kg, or 6, 12 and 24 units of the same product.'],
                ],
            ],
            'cta' => 'Install BRIX for free and launch your first pack today. No results, no pay.',
        ],
        'fbt' => [
            'meta' => [
                'title'       => 'Frequently bought together for Shopify | BRIX',
                'description' => 'AI-picked add-ons on the product and cart pages, pre-ticked with one total price. Frequently bought together in BRIX, free to install. No results, no pay.',
            ],
            'eyebrow' => 'Offer · Frequently bought together',
            'title'   => 'Frequently bought together: <em>Better together, bought together</em>',
            'text'    => 'BRIX AI finds products that go well together and recommends them on the product and cart pages, pre-ticked with one total price.',
            'example' => 'A $25 tee page shows $9 socks pre-ticked. One click adds both and the order becomes $34.',
            'demo'    => 'fbt',
            'demo_label' => 'Animation: a $25 tee page shows $9 socks pre-ticked. One click adds both and the order becomes $34.',
            'cards' => [
                ['AI-picked add-ons', 'AI-picked add-ons, pre-ticked with one total price.', ''],
                ['Product and cart pages', 'BRIX AI recommends products that complement each other on product and cart pages.', ''],
            ],
            'ai' => [
                'text'   => 'Type “Show socks with every tee” and BRIX AI builds the pairing as a draft for you to review. No code.',
                'prompt' => 'Socks with every tee',
                'draft'  => ['img' => 'tee', 'name' => 'Tee + socks', 'detail' => 'Socks pre-ticked on the tee page', 'price' => '$34'],
                'demo_label' => 'Animation: a merchant types “Socks with every tee” and BRIX AI builds a draft to review: $9 socks pre-ticked on the $25 tee page, $34 together.',
            ],
            'faq' => [
                'title' => 'Queries regarding <em>Frequently Bought Together</em>',
                'items' => [
                    ['What is frequently bought together?', 'Products that go well together, shown next to the one a shopper is viewing, pre-ticked with one total price. One click adds them all.'],
                    ['How does BRIX pick the add-ons?', 'BRIX AI finds products that go well together and recommends them as add-ons.'],
                    ['Where do the add-ons show?', 'On the product page and in the cart.'],
                ],
            ],
            'cta' => 'Install BRIX for free and launch frequently bought together today. No results, no pay.',
        ],
        'upsell' => [
            'meta' => [
                'title'       => 'Cart upsells and progress bar for Shopify | BRIX',
                'description' => 'Raise the order at the moment of purchase: frequently bought together, cart upsells and a free-shipping progress bar in BRIX, free to install. No results, no pay.',
            ],
            'eyebrow' => 'Offer · Upsells',
            'title'   => 'Upsells: Raise the order at <em>the moment of purchase</em>',
            'text'    => 'An upsell offers one more item or a reward while the shopper is already buying, on the product page and in the cart.',
            'example' => 'A $25 tee page shows $9 socks pre-ticked. One click adds both and the order becomes $34.',
            'demo'    => 'upsell',
            'demo_label' => 'Animation: a cart drawer shows the shopper is $12 away from free shipping. They add a $12 cap from the upsell slider and free shipping unlocks.',
            'cards' => [
                ['Frequently bought together', 'AI-picked add-ons, pre-ticked with one total price.', ''],
                ['Cart upsell', 'A slider says “Add $8 more to unlock 10% off”.', ''],
                ['Progress bar', '“$12 away from free shipping”. Set the goal 20–30% above your AOV.', ''],
            ],
            'ai' => [
                'text'   => 'Type “Offer a cap in the cart” and BRIX AI builds the upsell as a draft for you to review. No code.',
                'prompt' => 'Offer a cap in the cart',
                'draft'  => ['img' => 'cap', 'name' => 'Cap · cart upsell', 'detail' => 'Shown in the cart drawer', 'price' => '$12'],
                'demo_label' => 'Animation: a merchant types “Offer a cap in the cart” and BRIX AI builds a draft to review: a $12 cap shown as an upsell in the cart drawer.',
            ],
            'faq' => [
                'title' => 'Queries regarding <em>Cart Upsells</em>',
                'items' => [
                    ['What is a cart upsell?', 'One more item or a reward offered while the shopper is already buying. In the cart, a slider says “Add $8 more to unlock 10% off”.'],
                    ['Where should I set the free-shipping goal?', '20–30% above your average order value. The progress bar shows shoppers how close they are, such as “$12 away from free shipping”.'],
                    ['Where do upsells show?', 'On the product page and in the cart, while the shopper is already buying.'],
                ],
            ],
            'cta' => 'Install BRIX for free and launch your first upsell today. No results, no pay.',
        ],
    ],

    // The BRIX AI band's heading. Its text and animation come from each page's 'ai' in 'offers'.
    'ai' => [
        'title' => 'Build with <em>BRIX AI</em>',
    ],

    // Free for the first 20 BRIX orders (confirmed by the BRIX team; the document said 200 in two places).
    'pricing' => [
        'eyebrow' => 'Pricing',
        'title'   => 'No results, <em>no payment.</em>',
        'text'    => 'BRIX is free to install and has no monthly fee. If BRIX brings you fewer than 20 orders, you pay nothing.',
        'steps' => [
            ['Step 1', 'Install for $0', 'No monthly plan. Add the BRIX button to your store and start selling.'],
            ['Step 2', 'First 20 BRIX orders: no commission', 'BRIX-button orders are free until you have proof it works.'],
            ['Step 3', 'After 20, a small commission', 'We charge only on orders from shoppers who click the BRIX button and buy.'],
        ],
        'fair_title' => 'The BRIX button keeps it fair',
        'fair_text'  => 'Shoppers who click the BRIX button and buy from it are the only orders we take a commission on. Every other sale on your store stays 100% yours.',
    ],

    // The FAQ's heading comes from each page's 'faq' in 'offers', and so do its first questions. These come after them on every page.
    'faq' => [
        'eyebrow' => 'FAQ',
        'items' => [
            ['Is BRIX free to use?', 'BRIX is free to install. No results, no pay: if BRIX brings you fewer than 20 orders you pay nothing, and commission applies only to BRIX-button orders after your first 20.'],
            ['Do I need to code to use BRIX?', 'No. BRIX adds offers to your theme without code, and BRIX AI builds an offer from a plain-language prompt.'],
            ['What is the BRIX button?', 'A button on your store that shoppers click to see your offer. Orders that come through it are the only ones we charge on.'],
        ],
    ],

    // The closing band. Its line under the heading comes from each page's 'cta' in 'offers'.
    'cta' => [
        'title' => 'Ready to raise your <em>Average Order Value?</em>',
        'form' => [
            'title'       => 'Want help choosing? Talk to a BRIX expert',
            'text'        => 'Tell us about your store. We reply with the offers that fit.',
            'name'        => 'Your name',
            'phone'       => 'Phone number',
            'email'       => 'Work email',
            'site'        => 'Store website',
            'site_hint'   => 'https://yourstore.com',
            'optional'    => 'optional',
            'button'      => 'Talk to a BRIX expert',
            'sending'     => 'Sending your details…',
            'plan_note'   => 'Your setup plan answers are sent too, and your top 3 offers unlock.',
            // Under the button; the link goes to the website's own Privacy Policy (privacy.html).
            'privacy_note' => 'We only use these details to contact you about BRIX.',
            'privacy_link' => 'Privacy Policy',
            'done_title'  => 'Thank you',
            'done_text'   => 'A BRIX expert will reply to %s with the offers that fit your store.',
            'done_plan'   => 'See my top 3 offers',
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
        // [label, page] — a page key from 'offers', or '#pricing'. A page shows only its own link and the # links.
        'links' => [
            ['Shopify bundle app', 'bundle'],
            ['Quantity packs', 'packs'],
            ['Frequently bought together', 'fbt'],
            ['Cart upsells', 'upsell'],
            ['Pricing', '#pricing'],
        ],
        // On every page, after those: the website's own Privacy Policy and Terms pages (privacy.html and terms.html).
        'legal' => [
            ['Privacy Policy', 'privacy'],
            ['Terms and Conditions', 'terms'],
        ],
    ],
];
