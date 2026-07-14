<?php

use Illuminate\Support\Facades\Route;
use Modules\Variant\Http\Controllers\VariantStorefrontController;

/*
|--------------------------------------------------------------------------
| Variant Storefront API v1 Routes
|--------------------------------------------------------------------------
|
| Public variant reads for storefronts/headless clients.
|
*/

Route::get('store/products/{slug}/variants', [VariantStorefrontController::class, 'forProduct'])->name('store.products.variants');
Route::get('store/variants/{variantId}', [VariantStorefrontController::class, 'show'])->name('store.variants.show');
