<?php

return [
    // Never substitute the package's demo IP in real analytics.
    'testing' => ['enabled' => false, 'ip' => '127.0.0.1'],
    // A redirect must not wait through a chain of unavailable providers.
    'fallbacks' => [],
    'http' => ['timeout' => 1, 'connect_timeout' => 1],
];
