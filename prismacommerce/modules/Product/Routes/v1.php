<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Product Storefront API v1 Routes
|--------------------------------------------------------------------------
|
| Public catalog reads for storefronts/headless clients (active products only).
|
*/

Route::get('store/products', [ProductController::class, 'index'])->name('store.products.index');
Route::get('store/products/{slug}', [ProductController::class, 'show'])->name('store.products.show');
