<?php

namespace Modules\Store\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\StoreContextContract;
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
    }
}
