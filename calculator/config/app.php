<?php
/**
 * Site settings. Values come from .env (or real environment variables) with
 * safe defaults, so nothing secret ever lives in this file or in JavaScript.
 */
declare(strict_types=1);

if (!defined('BRIX_APP')) {
    http_response_code(404);
    exit;
}

return [
    'name'       => env('APP_NAME', 'BRIX AOV Revenue Growth Calculator'),
    'env'        => env('APP_ENV', 'production'),
    'debug'      => env_bool('APP_DEBUG', false),
    'url'        => rtrim((string) env('APP_URL', ''), '/'),
    'timezone'   => env('APP_TIMEZONE', 'UTC'),

    // Used to hash visitor IPs for rate limiting. Set a long random value in .env.
    'secret'     => env('APP_SECRET', ''),

    // Links. "Know More About BRIX" scrolls to the features section unless EXPLORE_URL is set.
    'install_url'   => env('INSTALL_URL', 'https://apps.shopify.com/brix-bundles'),
    'explore_url'   => env('EXPLORE_URL', '#features'),
    // The website's own Privacy Policy and Terms pages, one folder up (privacy.html and terms.html).
    'privacy_url'   => env('PRIVACY_URL', '../privacy'),
    'terms_url'     => env('TERMS_URL', '../terms'),
    // Optional: a scheduling link (Calendly, HubSpot...) shown after a lead is saved.
    'scheduler_url' => env('DEMO_SCHEDULER_URL', ''),
    'contact_email' => env('CONTACT_EMAIL', 'support@thebrix.io'),
    // Every saved lead is also added to this Google Sheet web app (ends in /exec). Empty: MySQL only.
    'sheet_url'     => env('SHEET_URL', ''),

    // Lead form rules. The form asks for name, email, phone and website URL.
    'phone_required'   => env_bool('PHONE_REQUIRED', true),
    'block_free_email' => env_bool('BLOCK_FREE_EMAIL', false),
    'min_fill_seconds' => (int) env('MIN_FILL_SECONDS', '3'),
    'max_leads_per_ip_hour' => (int) env('MAX_LEADS_PER_IP_HOUR', '5'),
    'duplicate_window_hours' => (int) env('DUPLICATE_WINDOW_HOURS', '24'),
];
