<?php
/**
 * Every word on the lead form (/lead-form). api/submit.php uses the error messages and the thank-you text too.
 */
declare(strict_types=1);

if (!defined('BRIX_LF')) {
    http_response_code(404);
    exit;
}

return [
    'meta' => [
        'title'       => 'Know more about BRIX: bundles, packs and upsells for Shopify',
        'description' => 'Share your store details and see how BRIX can sell more in every order. Bundles, packs and upsells for Shopify. No results, no pay.',
    ],

    'title' => 'BRIX: bundles, packs and upsells that raise your Shopify order value',
    'text'  => 'Share your store details and see how BRIX can sell more in every order. No results, no pay.',

    'form' => [
        'name'      => 'Name',
        'phone'     => 'Phone number',
        'email'     => 'Email',
        'site'      => 'Website URL',
        'site_hint' => 'https://yourstore.com',
        'button'    => 'Know more about BRIX',
        'consent'   => 'By submitting, you agree to be contacted by BRIX by email and WhatsApp.',
        // After the consent line: the website's own Privacy Policy page, one folder up (privacy.html).
        'privacy'   => ['Privacy Policy', '../privacy'],
        'sending'   => 'Sending…',
        'error'     => 'We could not send this just now. Please try again in a minute.',
        'errors' => [
            'name'  => 'Please enter your name.',
            'phone' => 'Please enter a valid phone number.',
            'email' => 'Please enter a valid email, like you@yourstore.com.',
            'site'  => 'Please enter your store website, like yourstore.com.',
        ],
        'done_title' => 'Thank you',
        'done_text'  => 'The BRIX team will contact you soon by email or WhatsApp.',
        'done_link'  => 'See BRIX on the Shopify App Store',
    ],

    // Under the form: the website's own Privacy Policy and Terms pages, one folder up (privacy.html and terms.html).
    'footer' => [
        ['Privacy Policy', '../privacy'],
        ['Terms and Conditions', '../terms'],
    ],
];
