<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Commerce Kernel Configuration
    |--------------------------------------------------------------------------
    |
    | Shared, foundation-level commerce settings. No persistence is involved at
    | the kernel level; store-scoped values arrive with the Store Foundation
    | (M1B-04) and Currency Foundation (M1B-05).
    |
    */

    // Fallback display currency (ISO 4217) used by the placeholder store context.
    'default_currency' => env('PRISMA_DEFAULT_CURRENCY', 'USD'),

    // Prefix applied to all commerce event names, e.g. commerce.order.created.
    'event_prefix' => 'commerce',

    // Default rounding mode for money multiplication.
    'rounding_mode' => 'half_up',
];
