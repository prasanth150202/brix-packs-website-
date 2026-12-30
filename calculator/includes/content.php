<?php
/**
 * Page copy that is repeated or reused (FAQ also feeds the FAQPage JSON-LD).
 * Feature claims follow the main BRIX site's wording.
 */
declare(strict_types=1);

if (!defined('BRIX_APP')) {
    http_response_code(404);
    exit;
}

return [
    'features' => [
        ['icon' => 'box',    'title' => 'Product Bundles',
         'text' => 'Shoppers build their own set from different collections and get your bundle discount.'],
        ['icon' => 'layers', 'title' => 'Quantity Packs',
         'text' => 'Give a better price when shoppers buy 2, 3 or more of the items they use often.'],
        ['icon' => 'link',   'title' => 'Frequently Bought Together',
         'text' => 'Show matching items on product and cart pages, so shoppers add what goes well together.'],
        ['icon' => 'cart',   'title' => 'Cart Upsells',
         'text' => 'Offer a useful add-on and show how close shoppers are to free shipping, right before they pay.'],
        ['icon' => 'wand',   'title' => 'Smart Product Recommendations',
         'text' => 'Suggest items that match what a shopper is viewing or already has in the cart.'],
    ],


    'faq' => [
        ['q' => 'What is Average Order Value?',
         'a' => 'Average order value (AOV) is the average amount a customer spends each time they place an order. When shoppers add a second product or pick a bigger pack, your AOV goes up, even if the number of orders stays the same.'],
        ['q' => 'How is AOV calculated?',
         'a' => 'Divide your total revenue by the number of orders in the same period. For example, $25,000 from 500 orders is a $50 AOV. Use one period (usually the last 30 days) and decide up front whether revenue includes shipping, tax, discounts and refunds. Keep that choice the same every month so the trend means something.'],
        ['q' => 'How can bundles increase AOV?',
         'a' => 'A bundle groups products that are used together and sells them as one offer, often with a small saving. A shopper who came for one item leaves with two or three, so the order is worth more without needing an extra visitor.'],
        ['q' => 'How do cart upsells help?',
         'a' => 'Cart upsells show a useful add-on right before the shopper pays, or show how close they are to a reward like free shipping. Small, well-matched additions raise the order value at the moment the shopper has already decided to buy.'],
        ['q' => 'Are the results guaranteed?',
         'a' => 'No. The calculator gives an estimate from the numbers you enter. It assumes your monthly visitors and conversion rate stay the same, and that the AOV increase applies to every order. Real results depend on your products, prices, offers and traffic.'],
        ['q' => 'Does BRIX work with Shopify?',
         'a' => 'Yes. BRIX is an app for Shopify stores. You install it from the Shopify App Store, then set up bundles, quantity packs, frequently bought together offers and cart upsells from inside the app. There is a free plan to start with.'],
        ['q' => 'Does a higher AOV improve ROAS?',
         'a' => 'Yes. If your ads bring the same number of orders, a bigger average order raises revenue, and so your return on ad spend, by the same percentage.'],
    ],
];
