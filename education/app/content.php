<?php
declare(strict_types=1);

/*
 * Repeated page content. Each list renders as cards, steps or questions in views/sections/.
 * Text is escaped when printed, so write plain text here (no HTML).
 */
return [

    // Chapters, in page order: [section id, short name for the chapter rail and chips, label above the chapter title]
    'chapters' => [
        ['aov', 'What is AOV', 'The basics'],
        ['experiment', 'Merchant A vs B', 'The experiment'],
        ['why', 'Why it matters', 'Why it matters'],
        ['who', 'Who it\'s for', 'Who it\'s for'],
        ['levers', 'The 6 levers', 'How it works'],
        ['steps', 'Your first bundle', 'Step by step'],
        ['calculator', 'AOV calculator', 'Free tool'],
        ['mistakes', '4 mistakes', 'Avoid these'],
        ['quiz', 'Quick quiz', 'Quick check'],
        ['faq', 'FAQ', 'FAQ'],
    ],

    // "Key takeaway" line at the end of each chapter.
    'takeaways' => [
        'aov'        => 'AOV is revenue divided by orders. Raise it and the traffic you already pay for earns more.',
        'experiment' => 'Same ad spend. Same traffic. Same conversion rate. The only change: what the shopper sees first.',
        'why'        => 'Bigger orders spread the cost of every click, creative and shipment over more revenue.',
        'who'        => 'Start with the bundle your customers already put together on their own.',
        'levers'     => 'Lead with one lever: the one closest to how your customers already shop.',
        'steps'      => 'Price the bundle above today\'s AOV, show it where intent is high, and give it 14 days.',
        'calculator' => 'A small lift per order adds up, because it repeats on every order, every month.',
        'mistakes'   => 'Price above AOV, lead with one offer, keep the free-shipping goal reachable, and only add what completes the purchase.',
    ],

    'why' => [
        ['icon' => 'chart', 'title' => 'Higher ROAS on the same spend', 'text' => 'Revenue per visitor rises while cost per visitor stays flat.'],
        ['icon' => 'box', 'title' => 'Lower shipping cost per item', 'text' => 'Three items in one box cost less to ship than three separate orders.'],
        ['icon' => 'cycle', 'title' => 'Faster stock movement', 'text' => 'Pair slow movers with best-sellers to clear inventory without deep discounts.'],
    ],

    // Who it's for: each category opens its own first-bundle idea.
    'categories' => [
        [
            'key' => 'skin', 'icon' => 'drop',
            'title' => 'Skincare & beauty',
            'text' => 'Routine bundles: cleanser + serum + SPF.',
            'idea' => [
                'title' => 'The 3-step routine',
                'text' => 'Put cleanser + serum + SPF together as one “complete routine” on your best-selling serum\'s product page, priced above your current AOV. Send ad traffic to a combo page built around it.',
                'levers' => [['Product bundles', '#lv-bundles'], ['Combo page', '#experiment']],
                'cta' => 'Build this bundle free', 'cta_id' => 'idea-skincare',
            ],
        ],
        [
            'key' => 'fashion', 'icon' => 'shirt',
            'title' => 'Fashion & kidswear',
            'text' => 'Complete-the-look sets and matching outfits.',
            'idea' => [
                'title' => 'Complete the look',
                'text' => 'Show the matching bottom and one accessory right under Add to cart, and sell sibling or parent-and-kid outfits as a matching set.',
                'levers' => [['Frequently bought together', '#lv-fbt'], ['Cart upsells', '#lv-upsells']],
                'cta' => 'Build this set free', 'cta_id' => 'idea-fashion',
            ],
        ],
        [
            'key' => 'supp', 'icon' => 'pill',
            'title' => 'Supplements & wellness',
            'text' => 'Buy 2 / buy 3 packs for monthly supply.',
            'idea' => [
                'title' => 'Monthly supply packs',
                'text' => 'Offer buy 1 / buy 2 / buy 3 tiers on your hero product and mark the 2-pack as most popular, so a one-month order becomes a two-month order.',
                'levers' => [['Quantity packs', '#lv-packs'], ['Free-shipping bar', '#lv-shipping']],
                'cta' => 'Build these packs free', 'cta_id' => 'idea-supplements',
            ],
        ],
        [
            'key' => 'food', 'icon' => 'gift',
            'title' => 'Food & gifting',
            'text' => 'Build-your-own boxes and festive hampers.',
            'idea' => [
                'title' => 'Build-your-own box',
                'text' => 'Let shoppers fill a box from several collections at a set price, and sell festive hampers as ready-made bundles for gifting season.',
                'levers' => [['Bundle builder', '#lv-builder'], ['Product bundles', '#lv-bundles']],
                'cta' => 'Build this box free', 'cta_id' => 'idea-food',
            ],
        ],
    ],

    // The 6 levers. 'demo' is the animated mock-up in views/demos/<demo>.php.
    'levers' => [
        [
            'id' => 'lv-bundles', 'demo' => 'bundles', 'title' => 'Product bundles',
            'before' => 'shopper buys one serum.',
            'after' => '“Complete routine — save 10%” adds two related products in one click.',
            'cta' => 'Create a bundle', 'cta_id' => 'lever-bundles',
        ],
        [
            'id' => 'lv-packs', 'demo' => 'packs', 'title' => 'Quantity packs',
            'before' => 'qty 1 by default.',
            'after' => '“Buy 2, save 15%” is highlighted as most popular.',
            'cta' => 'Add quantity packs', 'cta_id' => 'lever-packs',
        ],
        [
            'id' => 'lv-builder', 'demo' => 'builder', 'title' => 'Bundle builder (mix & match)',
            'before' => 'shoppers browse collections one by one.',
            'after' => 'they build a box from several collections at a set price.',
            'cta' => 'Launch a bundle builder', 'cta_id' => 'lever-builder',
        ],
        [
            'id' => 'lv-fbt', 'demo' => 'fbt', 'title' => 'Frequently bought together',
            'before' => 'related items hide on other pages.',
            'after' => 'the natural add-on sits right under Add to cart.',
            'cta' => 'Show frequently bought together', 'cta_id' => 'lever-fbt',
        ],
        [
            'id' => 'lv-shipping', 'demo' => 'shipping', 'title' => 'Free-shipping progress bar',
            'before' => 'cart at $38, shipping fee shown.',
            'after' => '“You\'re $12 away from free shipping” nudges one more item.',
            'cta' => 'Add a free-shipping bar', 'cta_id' => 'lever-shipping-bar',
        ],
        [
            'id' => 'lv-upsells', 'demo' => 'upsells', 'title' => 'Cart upsells',
            'before' => 'cart goes straight to checkout.',
            'after' => 'a relevant add-on appears in the cart drawer at the moment of highest intent.',
            'cta' => 'Turn on cart upsells', 'cta_id' => 'lever-cart-upsells',
        ],
    ],

    'steps' => [
        ['title' => 'Pick a hero product', 'text' => 'your best-seller or highest-traffic ad product.'],
        ['title' => 'Find its natural partners', 'text' => 'check which items already appear together in your orders.'],
        ['title' => 'Price above your current AOV', 'text' => 'a bundle cheaper than today\'s average order lowers AOV instead of raising it.'],
        ['title' => 'Show it where intent is high', 'text' => 'on the product page, a dedicated combo landing page, and in the cart.'],
        ['title' => 'Measure for 14 days', 'text' => 'track AOV, bundle take rate and revenue per visitor, then adjust.'],
    ],

    'mistakes' => [
        ['title' => 'Pricing below current AOV', 'text' => 'Shoppers buy the cheaper bundle instead of their usual cart.'],
        ['title' => 'Too many choices', 'text' => 'Five bundle options on one page slows the decision. Lead with one.'],
        ['title' => 'Unreachable free-shipping goal', 'text' => 'Set it 20–30% above AOV, not double it, or carts get abandoned.'],
        ['title' => 'Unrelated add-ons', 'text' => 'A random upsell feels like a sales pitch. Offer what completes the purchase.'],
    ],

    // 'answer' is the index of the right option (0 = first).
    'quiz' => [
        [
            'q' => 'A store made $12,000 from 300 orders last month. What is its AOV?',
            'options' => ['$40', '$36', '$45'], 'answer' => 0,
            'why' => 'AOV = total revenue ÷ number of orders: $12,000 ÷ 300 = $40.',
            'link' => ['#aov', 'Review: what is AOV'],
        ],
        [
            'q' => 'Your current AOV is $40. Which bundle price is most likely to raise it?',
            'options' => ['$29', '$35', '$55'], 'answer' => 2,
            'why' => 'Price above your current AOV. A bundle cheaper than today\'s average order lowers AOV instead of raising it.',
            'link' => ['#steps', 'Review: the 5 steps'],
        ],
        [
            'q' => 'With a $40 AOV, where should your free-shipping goal be?',
            'options' => ['$40', '$50', '$80'], 'answer' => 1,
            'why' => '20–30% above AOV is $48–$52. Doubling it to $80 gets carts abandoned.',
            'link' => ['#mistakes', 'Review: the 4 mistakes'],
        ],
        [
            'q' => 'Offering sunscreen to a shopper buying a serum is…',
            'options' => ['Upselling', 'Cross-selling'], 'answer' => 1,
            'why' => 'Cross-selling adds a related product. Upselling moves the shopper to a bigger or premium option, like a 3-pack instead of 1.',
            'link' => ['#faq', 'Review: FAQ'],
        ],
    ],

    'brix_points' => [
        'Free plan: first 20 orders a month free, then 0.8% commission on BRIX sales, capped at $49 a month',
        'Starter plan: $29 a month with a 7-day free trial',
        'Offers on product page, combo page and cart',
    ],

    // Also printed as FAQPage structured data in the page head.
    'faq' => [
        ['q' => 'What is a good average order value for a Shopify store?', 'a' => 'It depends on your category and price points. Compare against your own last 90 days rather than an industry average, and aim to grow it month over month.'],
        ['q' => 'How do I calculate average order value?', 'a' => 'Divide total revenue by the number of orders for the same period. $10,000 from 250 orders is a $40 AOV.'],
        ['q' => 'Do product bundles really increase AOV?', 'a' => 'Yes, when the bundle is priced above your current AOV and combines products people already buy together. Bundles priced below it can lower AOV.'],
        ['q' => 'What\'s the difference between upselling and cross-selling?', 'a' => 'Upselling moves a shopper to a bigger or premium option (a 3-pack instead of 1). Cross-selling adds a related product (sunscreen with a serum).'],
        ['q' => 'Should I send ad traffic to a product page or a combo page?', 'a' => 'Test both. Product pages suit single-need buyers; combo pages suit shoppers who need a full routine, set or kit — and usually lift order value.'],
        ['q' => 'Can I add bundles on Shopify without code?', 'a' => 'Yes. Bundle apps like BRIX add bundles, packs and cart offers to your theme without editing code.'],
    ],

    'final_points' => ['$0 to install', 'No code needed', 'All 6 levers in one app'],

    'footer_links' => [
        ['#top', 'AOV guide'],
        ['#lv-bundles', 'Bundles'],
        ['#lv-upsells', 'Upsells'],
        ['#calculator', 'Calculator'],
        // The website's own Privacy Policy and Terms pages, one folder up (privacy.html and terms.html).
        ['../privacy', 'Privacy Policy'],
        ['../terms', 'Terms and Conditions'],
    ],
];
