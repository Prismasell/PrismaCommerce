<?php

namespace Modules\Variant\Providers;

use Illuminate\Support\ServiceProvider;

class VariantServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
