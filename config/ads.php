<?php

return [
    // House promotions work immediately. Enable third-party inventory only after
    // configuring real ad units and your provider's consent requirements.
    'enabled' => env('ADS_ENABLED', false),
    'house_enabled' => env('ADS_HOUSE_ENABLED', true),
    'client' => env('ADSENSE_CLIENT', 'ca-pub-2098203324258204'),
    'slots' => [
        'top' => env('ADSENSE_SLOT_TOP'),
        'inline' => env('ADSENSE_SLOT_INLINE'),
        'bottom' => env('ADSENSE_SLOT_BOTTOM'),
    ],
];
