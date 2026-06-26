<?php

/*
|--------------------------------------------------------------------------
| Foundation Setting Definitions
|--------------------------------------------------------------------------
|
| Platform-level settings registered by the Settings module. These are schema
| definitions (the stored values live in the `settings` table). Later modules
| register their own definitions; no commerce settings live here.
|
| Secrets must never be defined as settings — keep credentials in `.env`.
|
*/

return [
    'cache_key' => 'prisma.settings.values',

    'definitions' => [
        [
            'key' => 'general.site_name',
            'group' => 'general',
            'type' => 'string',
            'default' => 'Prisma Commerce',
            'public' => true,
            'description' => 'Public name of the store/site.',
        ],
        [
            'key' => 'general.default_locale',
            'group' => 'general',
            'type' => 'string',
            'default' => 'en',
            'public' => true,
            'description' => 'Default application locale.',
        ],
        [
            'key' => 'general.default_timezone',
            'group' => 'general',
            'type' => 'string',
            'default' => 'UTC',
            'public' => true,
            'description' => 'Default application timezone.',
        ],
        [
            'key' => 'general.default_currency',
            'group' => 'general',
            'type' => 'currency',
            'default' => 'USD',
            'public' => true,
            'description' => 'Default display currency (ISO 4217).',
        ],
        [
            'key' => 'general.mail_from_name',
            'group' => 'general',
            'type' => 'string',
            'default' => 'Prisma Commerce',
            'public' => false,
            'description' => 'From name used on outgoing mail (admin-only).',
        ],
    ],
];
