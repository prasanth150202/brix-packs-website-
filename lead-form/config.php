<?php
/**
 * Settings for the lead form (/lead-form).
 * Read by index.php and api/submit.php only. This folder's .htaccess and the website's .htaccess block it from the web.
 * The page's words are in includes/content.php.
 */
declare(strict_types=1);

if (!defined('BRIX_LF')) {
    http_response_code(404);
    exit;
}

return [
    // The website's public address: the page's canonical link is this plus /lead-form/.
    'site_url' => 'https://bundles.thebrix.io/',

    // The link shown after the form is sent.
    'install_url' => 'https://apps.shopify.com/brix-bundles',

    // Each lead is saved in the BRIX Google Sheet with Source "Lead form", through the same Apps Script web app
    // as the website's other forms (google-sheet/demo-form.gs).
    'sheet_url' => 'https://script.google.com/macros/s/AKfycbw5pb9vPN5vfYztDsnQGeFgQ-i6xnXI8cCF_JNShVBxXYCZ67dG22yqUS7v3Ga4vN0IPg/exec',
];
