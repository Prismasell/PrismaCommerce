<?php

namespace Modules\Currency\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Currency\Contracts\CurrencyRegistryContract;
use Modules\Currency\Services\CurrencyRegistry;

class CurrencyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/currencies.php', 'prisma-currencies');

        $this->app->singleton(CurrencyRegistryContract::class, CurrencyRegistry::class);
    }

    public function boot(): void
    {
        //
    }
}
