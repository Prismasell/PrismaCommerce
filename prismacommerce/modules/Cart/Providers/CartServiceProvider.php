<?php

namespace Modules\Cart\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Cart\Services\CartService;
use Modules\Commerce\Contracts\CartContract;

class CartServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Implement the kernel cart contract: headless cart lifecycle with
        // pricing/tax snapshots.
        $this->app->singleton(CartContract::class, CartService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Route::middleware('api')
            ->prefix('api/v1')
            ->name('api.v1.')
            ->group(__DIR__.'/../Routes/v1.php');
    }
}
