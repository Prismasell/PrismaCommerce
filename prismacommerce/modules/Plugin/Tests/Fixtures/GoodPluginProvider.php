<?php

namespace Modules\Plugin\Tests\Fixtures;

use Illuminate\Support\ServiceProvider;

class GoodPluginProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->instance('plugin.good.booted', true);
    }
}
