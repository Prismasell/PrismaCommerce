<?php

namespace Modules\Order\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\OrderContract;
use Modules\Order\Services\OrderService;

class OrderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Implement the kernel order contract: read access + state coordination
        // over immutable order snapshots.
        $this->app->singleton(OrderContract::class, OrderService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
