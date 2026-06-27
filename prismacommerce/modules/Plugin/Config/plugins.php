<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Plugin Foundation Configuration
    |--------------------------------------------------------------------------
    |
    | Third-party plugins live in the project `plugins/` directory and are
    | discovered independently from official modules. Plugins are untrusted by
    | default and boot in isolation so a broken plugin cannot crash the platform.
    |
    */

    'base_path' => base_path('plugins'),

    'manifest_filename' => 'plugin.json',

    // The Prisma Commerce platform version used for plugin compatibility checks.
    'platform_version' => env('PRISMA_VERSION', '1.0.0'),

    'statuses' => ['active', 'inactive', 'disabled'],

    'trust_levels' => ['official', 'verified', 'community', 'untrusted'],

    // Capabilities a plugin may declare. Anything outside this allowlist is
    // rejected during validation.
    'capabilities' => [
        'routes',
        'migrations',
        'settings',
        'permissions',
        'events',
        'hooks',
        'admin-menu',
        'api',
    ],

    'cache' => [
        'enabled' => env('PRISMA_PLUGIN_CACHE_ENABLED', true),
        'key' => env('PRISMA_PLUGIN_CACHE_KEY', 'prisma.plugins.registry'),
        'ttl' => (int) env('PRISMA_PLUGIN_CACHE_TTL', 300),
    ],
];
