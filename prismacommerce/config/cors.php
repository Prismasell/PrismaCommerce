<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Configure the allowed origins for the API. Use a comma-separated list in
    | CORS_ALLOWED_ORIGINS for Next.js storefronts, mobile apps, and approved
    | third-party frontends. Avoid '*' in production.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('CORS_ALLOWED_ORIGINS', '')),
    ))) ?: ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => ['Idempotency-Replayed'],

    'max_age' => 0,

    'supports_credentials' => false,

];
