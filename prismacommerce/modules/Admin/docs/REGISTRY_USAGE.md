# Admin Registry Usage Examples

These examples show future usage patterns only. M1A-05 does not register real admin UI elements.

## Navigation

```php
use Modules\Admin\Contracts\NavigationRegistryContract;

app(NavigationRegistryContract::class)->register(
    key: 'settings',
    label: 'Settings',
    url: '/admin/settings',
    permission: 'admin.settings.view',
    sort: 50,
);
```

## Dashboard

```php
use Modules\Admin\Contracts\DashboardRegistryContract;

app(DashboardRegistryContract::class)->register(
    key: 'operations',
    label: 'Operations',
    class: OperationsDashboard::class,
    permission: 'admin.dashboard.operations',
);
```

## Widgets

```php
use Modules\Admin\Contracts\WidgetRegistryContract;

app(WidgetRegistryContract::class)->register(
    key: 'system-health',
    class: SystemHealthWidget::class,
    permission: 'admin.widgets.system-health',
);
```

## Pages

```php
use Modules\Admin\Contracts\PageRegistryContract;

app(PageRegistryContract::class)->register(
    key: 'system-diagnostics',
    class: SystemDiagnosticsPage::class,
    permission: 'admin.pages.system-diagnostics',
);
```

## Resources

```php
use Modules\Admin\Contracts\ResourceRegistryContract;

app(ResourceRegistryContract::class)->register(
    key: 'users',
    class: UserResource::class,
    permission: 'admin.resources.users',
);
```

## Boundary

The examples above are not implemented in M1A-05. They document the future extension contract only.
