<?php
/**
 * Settings for the Shopify bundles tutorial page (/top-funnel).
 * Read by index.php and api/checklist.php only. The website's .htaccess blocks it from the web.
 * The page's words are in includes/content.php.
 */
declare(strict_types=1);

if (!defined('BRIX_TF')) {
    http_response_code(404);
    exit;
}

return [
    // The page's public address: used for the canonical link and share previews.
    'page_url' => 'https://bundles.thebrix.io/top-funnel/',

    // "Install BRIX" and "See all features on Shopify".
    'install_url' => 'https://apps.shopify.com/brix-bundles',

    // "Know more about BRIX": the BRIX bundles home page (one folder up).
    'more_url' => '../',

    // "Send me the checklist" saves the email in the BRIX Google Sheet, through the same
    // Apps Script web app as the website's "Book a demo" form (google-sheet/demo-form.gs).
    'sheet_url' => 'https://script.google.com/macros/s/AKfycbw5pb9vPN5vfYztDsnQGeFgQ-i6xnXI8cCF_JNShVBxXYCZ67dG22yqUS7v3Ga4vN0IPg/exec',

    // "Watch on YouTube": the channel or playlist link. Empty: the button is hidden.
    'youtube_url' => '',

    // The video tutorials. Add each video's YouTube id (the part after "watch?v=") and its length.
    // The "Video tutorials" section shows once at least one video has an id; until then it is hidden.
    'videos' => [
        ['title' => 'Install and create your first pack', 'length' => '', 'youtube' => ''],
        ['title' => 'Build a mix-and-match box', 'length' => '', 'youtube' => ''],
        ['title' => 'Add frequently bought together', 'length' => '', 'youtube' => ''],
        ['title' => 'Set up the cart bar and upsells', 'length' => '', 'youtube' => ''],
        ['title' => 'Build an offer with BRIX AI', 'length' => '', 'youtube' => ''],
    ],
];
