<?php

namespace Modules\Catalog\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Catalog\Models\Brand;
use Modules\Catalog\Models\Category;
use Modules\Catalog\Policies\BrandPolicy;
use Modules\Catalog\Policies\CategoryPolicy;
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

        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Brand::class, BrandPolicy::class);

        Route::middleware('api')
            ->prefix('api/v1')
            ->name('api.v1.')
            ->group(__DIR__.'/../Routes/v1.php');
    }
}
