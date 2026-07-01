<?php

namespace Modules\Catalog\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Catalog\Services\CatalogService;
use Modules\Commerce\Contracts\ProductCatalogContract;

class CatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Enhance the catalog contract with categories/brands/filters over the
        // Product module's base implementation.
        $this->app->singleton(ProductCatalogContract::class, CatalogService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
