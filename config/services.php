<?php

return [
    'email_verification' => [
        'enabled' => env('EMAIL_VERIFICATION_ENABLED', false),
        'cleanup_enabled' => env('EMAIL_VERIFICATION_CLEANUP_ENABLED', false),
    ],
    'google_analytics' => ['id' => env('GOOGLE_ANALYTICS_ID')],
    'search_console' => ['verification' => env('GOOGLE_SITE_VERIFICATION')],
    'site_analytics' => ['enabled' => env('SITE_ANALYTICS_ENABLED', true)],
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
     
    'google' => [
        'safe_browsing_key' => env('GOOGLE_SAFE_BROWSING_KEY'),
    ],

    'dodo' => [
        'checkout_enabled' => env('DODO_CHECKOUT_ENABLED', true),
        'api_key' => env('DODO_PAYMENTS_API_KEY'),
        'webhook_key' => env('DODO_PAYMENTS_WEBHOOK_KEY'),
        'base_url' => env('DODO_PAYMENTS_BASE_URL', 'https://test.dodopayments.com'),
        'pro_monthly_product_id' => env('DODO_PRO_MONTHLY_PRODUCT_ID'),
        'pro_monthly_legacy_product_id' => env('DODO_PRO_MONTHLY_LEGACY_PRODUCT_ID'),
        'pro_lifetime_product_id' => env('DODO_PRO_LIFETIME_PRODUCT_ID'),
        'creator_product_id' => env('DODO_CREATOR_PRODUCT_ID'),
        'growth_product_id' => env('DODO_GROWTH_PRODUCT_ID'),
        'agency_product_id' => env('DODO_AGENCY_PRODUCT_ID'),
        'weekly_product_id' => env('DODO_WEEKLY_PRODUCT_ID'),
        'annual_product_id' => env('DODO_ANNUAL_PRODUCT_ID'),
        'creator_monthly_product_id' => env('DODO_CREATOR_MONTHLY_PRODUCT_ID'),
        'creator_yearly_product_id' => env('DODO_CREATOR_YEARLY_PRODUCT_ID'),
        'growth_monthly_product_id' => env('DODO_GROWTH_MONTHLY_PRODUCT_ID'),
        'growth_yearly_product_id' => env('DODO_GROWTH_YEARLY_PRODUCT_ID'),
    ],
];
