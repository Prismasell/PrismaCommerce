<?php

namespace Modules\Checkout\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Checkout\Services\CheckoutService;
use Modules\Commerce\Contracts\CheckoutContract;

class CheckoutServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Implement the kernel checkout contract: cart -> order orchestration.
        $this->app->singleton(CheckoutContract::class, CheckoutService::class);
    }

    public function boot(): void
    {
        Route::middleware('api')
            ->prefix('api/v1')
            ->name('api.v1.')
            ->group(__DIR__.'/../Routes/v1.php');
    }
}
