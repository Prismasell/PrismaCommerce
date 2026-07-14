<?php

namespace Modules\Variant\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Variant\Models\Attribute;
use Modules\Variant\Models\ProductVariant;
use Modules\Variant\Policies\AttributePolicy;
use Modules\Variant\Policies\VariantPolicy;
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

        Gate::policy(Attribute::class, AttributePolicy::class);
        Gate::policy(ProductVariant::class, VariantPolicy::class);

        Route::middleware('api')
            ->prefix('api/v1')
            ->name('api.v1.')
            ->group(__DIR__.'/../Routes/v1.php');
    }
}
