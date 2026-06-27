<?php

use Illuminate\Support\Facades\Route;
use Modules\Api\Http\Controllers\AdminDiagnosticsController;
use Modules\Api\Http\Controllers\DiagnosticsController;
use Modules\Api\Http\Controllers\PingController;

/*
|--------------------------------------------------------------------------
| API v1 Routes
|--------------------------------------------------------------------------
|
| Loaded under the /api/v1 prefix with the "api" middleware group. Foundation
| and diagnostics endpoints only — no commerce, customer, or checkout APIs.
|
*/

Route::get('ping', PingController::class)->name('ping');
Route::get('diagnostics', [DiagnosticsController::class, 'index'])->name('diagnostics');
Route::get('openapi.json', [DiagnosticsController::class, 'openapi'])->name('openapi');

// Admin API: authenticated, permission-gated, token-scope-aware, admin rate tier.
Route::middleware(['auth:sanctum', 'throttle:api-admin', 'api.permission:api.access,admin:read'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('diagnostics', AdminDiagnosticsController::class)->name('diagnostics');
    });
