<?php

namespace Modules\Pricing\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\PricingContract;
use Modules\Pricing\Services\PricingService;

class PricingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PricingContract::class, PricingService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
