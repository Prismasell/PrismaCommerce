<?php

namespace Modules\Commerce\Providers;

use Illuminate\Support\ServiceProvider;

class CommerceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/commerce.php', 'prisma-commerce');
    }

    public function boot(): void
    {
        //
    }
}
