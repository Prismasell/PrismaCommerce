<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Currency Foundation
    |--------------------------------------------------------------------------
    |
    | ISO 4217 currency definitions: minor-unit digits (decimal places) and a
    | display symbol. The catalogue is static config (no table). `enabled` is the
    | set offered by the platform; `default` is the fallback display currency.
    |
    */

    'default' => env('PRISMA_DEFAULT_CURRENCY', 'USD'),

    'enabled' => ['USD', 'EUR', 'GBP', 'PKR', 'JPY', 'AED'],

    'definitions' => [
        'USD' => ['name' => 'US Dollar', 'digits' => 2, 'symbol' => '$'],
        'EUR' => ['name' => 'Euro', 'digits' => 2, 'symbol' => '€'],
        'GBP' => ['name' => 'Pound Sterling', 'digits' => 2, 'symbol' => '£'],
        'PKR' => ['name' => 'Pakistani Rupee', 'digits' => 2, 'symbol' => 'Rs'],
        'JPY' => ['name' => 'Japanese Yen', 'digits' => 0, 'symbol' => '¥'],
        'AED' => ['name' => 'UAE Dirham', 'digits' => 2, 'symbol' => 'د.إ'],
        'BHD' => ['name' => 'Bahraini Dinar', 'digits' => 3, 'symbol' => '.د.ب'],
    ],
];
