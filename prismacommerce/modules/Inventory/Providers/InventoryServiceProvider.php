<?php

namespace Modules\Inventory\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\InventoryContract;
use Modules\Inventory\Services\InventoryService;

class InventoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Implement the kernel inventory contract: availability + the reservation
        // flow that prevents overselling.
        $this->app->singleton(InventoryContract::class, InventoryService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
