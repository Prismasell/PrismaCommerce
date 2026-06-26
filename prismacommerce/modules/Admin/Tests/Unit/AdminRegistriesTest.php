<?php

namespace Modules\Admin\Tests\Unit;

use Modules\Admin\Contracts\AdminPanelContract;
use Modules\Admin\Services\AdminPanelRegistry;
use Modules\Admin\Services\DashboardRegistry;
use Modules\Admin\Services\NavigationRegistry;
use Modules\Admin\Services\PageRegistry;
use Modules\Admin\Services\ResourceRegistry;
use Modules\Admin\Services\WidgetRegistry;
use Tests\TestCase;

class AdminRegistriesTest extends TestCase
{
    public function test_admin_panel_registry_tracks_registered_panels(): void
    {
        $registry = new AdminPanelRegistry();
        $registry->register(new class implements AdminPanelContract {
            public function id(): string
            {
                return 'admin';
            }

            public function path(): string
            {
                return 'admin';
            }

            public function label(): string
            {
                return 'Admin';
            }

            public function permissions(): array
            {
                return ['admin.access'];
            }

            public function diagnostics(): array
            {
                return ['status' => 'registered'];
            }
        });

        $this->assertSame('Admin', $registry->get('admin')->label());
        $this->assertSame(['admin'], array_keys($registry->all()));
    }

    public function test_navigation_registry_records_sorted_navigation_items(): void
    {
        $registry = new NavigationRegistry();
        $registry->register('settings', 'Settings', '/admin/settings', 'admin.settings.view', 50);
        $registry->register('dashboard', 'Dashboard', '/admin', 'admin.access', 10);

        $this->assertSame(['dashboard', 'settings'], array_keys($registry->all()));
        $this->assertSame('Dashboard', $registry->get('dashboard')['label']);
    }

    public function test_dashboard_registry_records_permission_placeholders(): void
    {
        $registry = new DashboardRegistry();
        $registry->register('main', 'Main Dashboard', 'DashboardClass', 'admin.dashboard.view');

        $this->assertSame('admin.dashboard.view', $registry->get('main')['permission']);
    }

    public function test_widget_page_and_resource_registries_store_class_references(): void
    {
        $widgets = new WidgetRegistry();
        $pages = new PageRegistry();
        $resources = new ResourceRegistry();

        $widgets->register('stats', 'StatsWidget', 'admin.widgets.stats');
        $pages->register('system', 'SystemPage', 'admin.pages.system');
        $resources->register('users', 'UserResource', 'admin.resources.users');

        $this->assertSame('StatsWidget', $widgets->get('stats')['class']);
        $this->assertSame('SystemPage', $pages->get('system')['class']);
        $this->assertSame('UserResource', $resources->get('users')['class']);
    }
}
