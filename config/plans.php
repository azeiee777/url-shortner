<?php

return [
    // The public price, feature matrix and authorization rules share one catalog.
    'sellable' => ['creator', 'growth'],
    'legacy' => ['weekly' => 'creator', 'annual' => 'creator', 'agency' => 'growth'],
    'tiers' => [
        'free' => [
            'name' => 'Free', 'description' => 'Clean links for everyday sharing.',
            'monthly' => 0, 'yearly' => 0, 'analytics_days' => 30,
            'features' => ['Unlimited manual short links', 'Custom aliases and QR codes', '30 days of click analytics', 'Your existing links stay active'],
            'entitlements' => [],
        ],
        'creator' => [
            'name' => 'Creator', 'description' => 'Keep shared links useful long after you post them.',
            'monthly' => 5, 'yearly' => 49, 'analytics_days' => 365,
            'features' => ['Everything in Free', 'Ad-free while signed in', 'Edit destinations without changing links', 'Password protection and expiry dates', 'UTM campaign URL builder', '365 days of analytics and CSV exports'],
            'entitlements' => ['ad_free' => true, 'csv_export' => true, 'link_controls' => true, 'utm_builder' => true],
        ],
        'growth' => [
            'name' => 'Growth', 'description' => 'Organize campaigns and automate repetitive link work.',
            'monthly' => 12, 'yearly' => 119, 'analytics_days' => 730,
            'bulk_limit' => 100, 'api_monthly_limit' => 1000,
            'features' => ['Everything in Creator', 'Campaign labels and filtered reporting', 'Create up to 100 links in a batch', 'Link API with scoped, revocable keys', '1,000 API link creations per month', '730 days of analytics and CSV exports'],
            'entitlements' => ['ad_free' => true, 'csv_export' => true, 'link_controls' => true, 'utm_builder' => true, 'campaigns' => true, 'bulk_links' => true, 'api_access' => true],
        ],
    ],
];
