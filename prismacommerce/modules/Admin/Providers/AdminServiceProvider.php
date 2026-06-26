<?php

namespace Modules\Admin\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Admin\Contracts\DashboardRegistryContract;
use Modules\Admin\Contracts\NavigationRegistryContract;
use Modules\Admin\Contracts\PageRegistryContract;
use Modules\Admin\Contracts\ResourceRegistryContract;
use Modules\Admin\Contracts\WidgetRegistryContract;
use Modules\Admin\Services\AdminPanelRegistry;
use Modules\Admin\Services\DashboardRegistry;
use Modules\Admin\Services\NavigationRegistry;
use Modules\Admin\Services\PageRegistry;
use Modules\Admin\Services\ResourceRegistry;
use Modules\Admin\Services\WidgetRegistry;

class AdminServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AdminPanelRegistry::class);
        $this->app->singleton(NavigationRegistryContract::class, NavigationRegistry::class);
        $this->app->singleton(DashboardRegistryContract::class, DashboardRegistry::class);
        $this->app->singleton(WidgetRegistryContract::class, WidgetRegistry::class);
        $this->app->singleton(PageRegistryContract::class, PageRegistry::class);
        $this->app->singleton(ResourceRegistryContract::class, ResourceRegistry::class);
    }

    public function boot(): void
    {
        //
    }
}
