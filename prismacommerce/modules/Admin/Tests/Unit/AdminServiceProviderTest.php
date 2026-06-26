<?php

namespace Modules\Admin\Tests\Unit;

use Modules\Admin\Contracts\DashboardRegistryContract;
use Modules\Admin\Contracts\NavigationRegistryContract;
use Modules\Admin\Contracts\PageRegistryContract;
use Modules\Admin\Contracts\ResourceRegistryContract;
use Modules\Admin\Contracts\WidgetRegistryContract;
use Modules\Admin\Providers\AdminServiceProvider;
use Modules\Admin\Services\AdminPanelRegistry;
use Modules\Admin\Services\DashboardRegistry;
use Modules\Admin\Services\NavigationRegistry;
use Modules\Admin\Services\PageRegistry;
use Modules\Admin\Services\ResourceRegistry;
use Modules\Admin\Services\WidgetRegistry;
use Tests\TestCase;

class AdminServiceProviderTest extends TestCase
{
    public function test_admin_service_provider_binds_foundation_registries(): void
    {
        $this->app->register(AdminServiceProvider::class);

        $this->assertInstanceOf(AdminPanelRegistry::class, app(AdminPanelRegistry::class));
        $this->assertInstanceOf(NavigationRegistry::class, app(NavigationRegistryContract::class));
        $this->assertInstanceOf(DashboardRegistry::class, app(DashboardRegistryContract::class));
        $this->assertInstanceOf(WidgetRegistry::class, app(WidgetRegistryContract::class));
        $this->assertInstanceOf(PageRegistry::class, app(PageRegistryContract::class));
        $this->assertInstanceOf(ResourceRegistry::class, app(ResourceRegistryContract::class));
    }
}
