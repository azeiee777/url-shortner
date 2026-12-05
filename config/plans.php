<?php

return [
    // The public price, feature matrix and authorization rules share one catalog.
    'sellable' => ['pro'],
    'billable_intervals' => ['monthly', 'lifetime'],
    'legacy' => ['weekly' => 'pro', 'annual' => 'pro', 'agency' => 'pro', 'creator' => 'pro', 'growth' => 'pro'],
    'tiers' => [
        'free' => [
            'name' => 'Free', 'description' => 'Clean links for everyday sharing.',
            'monthly' => 0, 'lifetime' => 0, 'analytics_days' => 30,
            'features' => ['Unlimited manual short links', 'Custom aliases and QR codes', '30 days of click analytics', 'Your existing links stay active'],
            'entitlements' => [],
        ],
        'pro' => [
            'name' => 'Pro', 'description' => 'All TinyUrls tools, ad-free, for one simple price.',
            'monthly' => 2, 'lifetime' => 10, 'analytics_days' => 730,
            'bulk_limit' => 100, 'api_monthly_limit' => 1000,
            'features' => ['Everything in Free', 'No ads while signed in', 'Edit destinations without changing links', 'Password protection and expiry dates', 'UTM campaign URL builder', 'Campaign labels and filtered reporting', 'Create up to 100 links in a batch', 'API access with 1,000 link creations per month', '730 days of analytics and CSV exports'],
            'entitlements' => ['ad_free' => true, 'csv_export' => true, 'link_controls' => true, 'utm_builder' => true, 'campaigns' => true, 'bulk_links' => true, 'api_access' => true],
        ],
    ],
];
