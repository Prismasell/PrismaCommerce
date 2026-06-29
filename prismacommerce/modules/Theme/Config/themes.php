<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Theme Foundation Configuration
    |--------------------------------------------------------------------------
    |
    | Storefront themes live in the project `themes/` directory. Themes are
    | declarative (views, layouts, sections, assets) and may NOT register APIs,
    | permissions, migrations, or routes. Exactly one theme is active at a time.
    |
    */

    'base_path' => base_path('themes'),

    'manifest_filename' => 'theme.json',

    'platform_version' => env('PRISMA_VERSION', '1.0.0'),

    // The fallback theme used when the active theme is missing/disabled/broken.
    'default_theme' => 'default',

    // The setting key that stores the active theme slug.
    'active_setting_key' => 'theme.active',

    'statuses' => ['available', 'disabled'],

    'trust_levels' => ['official', 'verified', 'community', 'untrusted'],

    // Themes are presentation-only. Capabilities outside this allowlist
    // (notably api, permissions, migrations, routes) are rejected.
    'capabilities' => [
        'sections',
        'blocks',
        'layouts',
        'assets',
        'components',
        'templates',
        'settings',
    ],

    'cache' => [
        'enabled' => env('PRISMA_THEME_CACHE_ENABLED', true),
        'key' => env('PRISMA_THEME_CACHE_KEY', 'prisma.themes.registry'),
        'ttl' => (int) env('PRISMA_THEME_CACHE_TTL', 300),
    ],
];
