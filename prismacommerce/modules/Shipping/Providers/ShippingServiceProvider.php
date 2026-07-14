<?php

namespace Modules\Shipping\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\ShippingProviderContract;
use Modules\Shipping\Services\ShippingProviderRegistry;

class ShippingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ShippingProviderRegistry::class);

        // Convenience binding: the default provider resolves the kernel contract.
        $this->app->bind(ShippingProviderContract::class, fn ($app) => $app->make(ShippingProviderRegistry::class)->default());
    }

    public function boot(): void
    {
        // Register the built-in flat-rate provider as the default. Plugins
        // register additional carriers against the same registry.
        $this->app->make(ShippingProviderRegistry::class)
            ->register(FlatRateShippingProvider::CODE, FlatRateShippingProvider::class, default: true);
    }
}
