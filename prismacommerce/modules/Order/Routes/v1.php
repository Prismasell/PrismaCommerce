<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\Http\Controllers\OrderStorefrontController;

/*
|--------------------------------------------------------------------------
| Order Storefront API v1 Routes
|--------------------------------------------------------------------------
|
| Public order confirmation by public id (the id is the view capability), as
| shown to the customer after checkout.
|
*/

Route::get('store/orders/{orderId}', [OrderStorefrontController::class, 'show'])->name('store.orders.show');
