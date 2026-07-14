<?php

use Illuminate\Support\Facades\Route;
use Modules\Checkout\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| Checkout Storefront API v1 Routes
|--------------------------------------------------------------------------
|
| Headless checkout for a cart. `place` carries the api.idempotent middleware and
| uses the Idempotency-Key header so repeated submissions return the same order
| without re-charging.
|
*/

Route::prefix('store/carts/{cartId}/checkout')->name('store.checkout.')->group(function (): void {
    Route::post('validate', [CheckoutController::class, 'validate'])->name('validate');
    Route::post('/', [CheckoutController::class, 'place'])->middleware('api.idempotent')->name('place');
});
