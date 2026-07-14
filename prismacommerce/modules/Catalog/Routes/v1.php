<?php

use Illuminate\Support\Facades\Route;
use Modules\Catalog\Http\Controllers\CatalogStorefrontController;

/*
|--------------------------------------------------------------------------
| Catalog Storefront API v1 Routes
|--------------------------------------------------------------------------
|
| Public taxonomy reads for storefronts/headless clients (active only).
|
*/

Route::get('store/categories', [CatalogStorefrontController::class, 'categories'])->name('store.categories.index');
Route::get('store/categories/{slug}', [CatalogStorefrontController::class, 'category'])->name('store.categories.show');
Route::get('store/brands', [CatalogStorefrontController::class, 'brands'])->name('store.brands.index');
Route::get('store/brands/{slug}', [CatalogStorefrontController::class, 'brand'])->name('store.brands.show');
