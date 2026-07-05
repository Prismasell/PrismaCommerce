<?php

use Illuminate\Support\Facades\Route;
use Modules\Cart\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Cart Storefront API v1 Routes
|--------------------------------------------------------------------------
|
| Headless cart endpoints for storefronts/headless clients. Carts are addressed
| by public id (no sessions). Mutations accept an Idempotency-Key header so
| repeated submissions are safe (api.idempotent, M1A-08).
|
*/

Route::prefix('store/carts')->name('store.carts.')->group(function (): void {
    Route::get('{cartId}', [CartController::class, 'show'])->name('show');
    Route::get('{cartId}/price', [CartController::class, 'price'])->name('price');

    Route::middleware('api.idempotent')->group(function (): void {
        Route::post('/', [CartController::class, 'store'])->name('store');
        Route::post('{cartId}/items', [CartController::class, 'addItem'])->name('items.add');
        Route::patch('{cartId}/items/{itemId}', [CartController::class, 'updateItem'])->name('items.update');
        Route::delete('{cartId}/items/{itemId}', [CartController::class, 'removeItem'])->name('items.remove');
    });
});
