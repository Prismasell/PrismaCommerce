<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Tax Foundation
    |--------------------------------------------------------------------------
    |
    | Tax classes categorize goods for rate lookup. Rates and zones live in the
    | database; classes are a config catalogue. Products reference a class by key.
    |
    */

    'classes' => ['standard', 'reduced', 'zero'],

    'default_class' => 'standard',

    'shipping_tax_class' => 'standard',
];
