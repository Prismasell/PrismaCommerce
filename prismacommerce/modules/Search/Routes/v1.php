<?php

use Illuminate\Support\Facades\Route;
use Modules\Search\Http\Controllers\SearchController;

/*
|--------------------------------------------------------------------------
| Search Storefront API v1 Routes
|--------------------------------------------------------------------------
|
| Public catalog search over storefront-safe projections (active products only).
|
*/

Route::get('store/search', [SearchController::class, 'index'])->name('store.search.index');
