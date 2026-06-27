<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Loaded with the "api" middleware group under the /api prefix. Versioned
| endpoints are delegated to the Prisma API module. Requests to /api/* that do
| not match a versioned route fall through to a standard 404 envelope.
|
*/

Route::prefix('v1')
    ->name('api.v1.')
    ->group(base_path('modules/Api/Routes/v1.php'));
