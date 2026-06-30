<?php

namespace Modules\Currency\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Currency\Contracts\CurrencyRegistryContract;
use Modules\Currency\Contracts\MoneyFormatterContract;
use Modules\Currency\Services\CurrencyRegistry;
use Modules\Currency\Services\MoneyFormatter;

class CurrencyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/currencies.php', 'prisma-currencies');

        $this->app->singleton(CurrencyRegistryContract::class, CurrencyRegistry::class);
        $this->app->singleton(MoneyFormatterContract::class, MoneyFormatter::class);
    }

    public function boot(): void
    {
        //
    }
}
