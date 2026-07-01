<?php

namespace Modules\Tax\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\TaxProviderContract;
use Modules\Tax\Services\TaxCalculator;

class TaxServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/tax.php', 'prisma-tax');

        // The default tax provider. Plugins extend taxation by rebinding this
        // contract to their own calculator.
        $this->app->singleton(TaxProviderContract::class, TaxCalculator::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
