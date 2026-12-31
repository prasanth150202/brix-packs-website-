<?php
/**
 * Settings for the feature pages (/bundle, /packs, /fbt and /upsell).
 * Read by index.php and api/expert.php only. The website's .htaccess blocks it from the web.
 * The pages' words are in includes/content.php.
 */
declare(strict_types=1);

if (!defined('BRIX_OF')) {
    http_response_code(404);
    exit;
}

return [
    // The website's public address: each page's canonical link is this plus its name (…/bundle).
    'site_url' => 'https://bundles.thebrix.io/',

    // "Install BRIX" and "Install BRIX for free".
    'install_url' => 'https://apps.shopify.com/brix-bundles',

    // "Talk to a BRIX expert" saves the visitor's details in the BRIX Google Sheet, through the same
    // Apps Script web app as the website's "Book a demo" form (google-sheet/demo-form.gs).
    'sheet_url' => 'https://script.google.com/macros/s/AKfycbw5pb9vPN5vfYztDsnQGeFgQ-i6xnXI8cCF_JNShVBxXYCZ67dG22yqUS7v3Ga4vN0IPg/exec',
];
