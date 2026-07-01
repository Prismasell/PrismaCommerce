<?php

namespace Modules\Variant\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Variant\Services\VariantCatalogService;

class VariantServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Complete the catalog contract with variant reads (over the Catalog
        // module's category/brand implementation).
        $this->app->singleton(ProductCatalogContract::class, VariantCatalogService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
