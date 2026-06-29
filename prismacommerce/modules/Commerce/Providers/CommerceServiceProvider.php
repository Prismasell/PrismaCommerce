<?php

namespace Modules\Commerce\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\ExtensionRegistryContract;
use Modules\Commerce\Contracts\StoreContextContract;
use Modules\Commerce\Database\MigrationMacros;
use Modules\Commerce\Services\DefaultStoreContext;
use Modules\Commerce\Services\ExtensionRegistry;

class CommerceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/commerce.php', 'prisma-commerce');

        $this->app->singleton(ExtensionRegistryContract::class, ExtensionRegistry::class);
        $this->app->alias(ExtensionRegistryContract::class, 'prisma.commerce.extensions');

        // Single-store placeholder until the Store Foundation (M1B-04).
        $this->app->singleton(StoreContextContract::class, DefaultStoreContext::class);
    }

    public function boot(): void
    {
        MigrationMacros::register();
    }
}
