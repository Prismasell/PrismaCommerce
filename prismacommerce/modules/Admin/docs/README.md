# Admin Module Foundation

## Goal

M1A-05 introduces `modules/Admin` as the official Admin module foundation for Prisma Commerce.

The module defines contracts and in-memory registries for Filament-backed admin composition. It does not create Filament resources, routes, migrations, or commerce behavior.

## Architecture

The Admin module belongs to the Core Layer because it provides administrative composition primitives used by later modules.

Responsibilities:

- Admin panel registration contract.
- Navigation registration contract.
- Dashboard registration contract.
- Widget registration contract.
- Page registration contract.
- Resource registration contract.
- Permission placeholders through registry metadata.
- Diagnostics hooks through `AdminPanelContract::diagnostics()`.

Service boundaries:

- `AdminServiceProvider` binds registry contracts only.
- Registries store class references and metadata only.
- Actual Filament pages, widgets, resources, routes, and permissions are added by later modules.

## Database Schema

No migrations are included.

## APIs

No routes or API endpoints are included.

## Permissions

Permissions are placeholders only. Registry entries may include permission strings so later permission modules can enforce access rules.

No permissions are seeded or synchronized in M1A-05.

## Admin UI

No Filament resources, pages, widgets, or navigation are registered with Filament in this milestone.

M1A-05 only creates registry contracts that future modules can use to contribute admin UI elements.

## Tests

Tests are included under:

```text
modules/Admin/Tests/Unit/
```

Run:

```bash
php artisan test modules/Admin/Tests/Unit
```

## Future Extension Points

- Later modules may register admin navigation items through `NavigationRegistryContract`.
- Later modules may register dashboard definitions through `DashboardRegistryContract`.
- Later modules may register widget class references through `WidgetRegistryContract`.
- Later modules may register page class references through `PageRegistryContract`.
- Later modules may register resource class references through `ResourceRegistryContract`.
- A later permissions milestone may consume permission placeholders from registry metadata.
- A later diagnostics milestone may consume admin panel diagnostics metadata.

## Acceptance Criteria

- `modules/Admin/module.json` is valid and discoverable by the M1A-03 registry.
- Admin provider binds only foundation registries.
- No migrations, APIs, routes, Filament resources, business logic, or commerce features are added.
