<?php

use Illuminate\Support\Facades\Route;
use Modules\Store\Http\Controllers\StoreController;

/*
|--------------------------------------------------------------------------
| Store API v1 Routes
|--------------------------------------------------------------------------
|
| Public store configuration for storefronts and headless clients.
|
*/

Route::get('store', StoreController::class)->name('store.show');
