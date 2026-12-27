<?php

// Cross-origin access for the guest app (web build): the API and the
// website's public translation files, which the app shares with the site.
return [
    'paths' => ['api/*', 'i18n/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
