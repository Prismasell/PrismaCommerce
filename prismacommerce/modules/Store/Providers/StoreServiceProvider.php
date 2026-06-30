<?php

namespace Modules\Store\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\StoreContextContract;
use Modules\Store\Models\Store;
use Modules\Store\Policies\StorePolicy;
use Modules\Store\Services\StoreContext;

class StoreServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Replace the Commerce kernel's single-store placeholder with the
        // database-backed store context (Store loads after Commerce).
        $this->app->singleton(StoreContextContract::class, StoreContext::class);
        $this->app->alias(StoreContextContract::class, 'prisma.store');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Gate::policy(Store::class, StorePolicy::class);

        // Store API endpoints under the shared /api/v1 group (api middleware
        // applies the standard envelope and JSON handling).
        Route::middleware('api')
            ->prefix('api/v1')
            ->name('api.v1.')
            ->group(__DIR__.'/../Routes/v1.php');
    }
}
