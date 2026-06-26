# M1A-05: Admin Module Foundation

## Goal

Introduce `modules/Admin` as the official Admin module foundation and wire
dependency-ordered module-provider booting so the Admin module loads after Core.
No Filament resources, routes, migrations, or commerce behavior are added.

## Scope

- Admin module manifest (`layer: core`, depends on `core`).
- Admin service provider binding registry contracts only.
- Admin composition contracts: panel, navigation, dashboard, widget, page,
  resource registration.
- In-memory registries backing each contract.
- Dependency-ordered module-provider booting through the module registry.
- Circular-dependency and missing-dependency detection.
- Unit and feature tests, including module test discovery wiring.

## Out of Scope

- Filament resources, pages, widgets, and admin routes.
- Authentication and authorization screens.
- Commerce, CMS, plugin, or theme behavior.
- Database tables, migrations, and permission seeding.
- Admin module management UI.

## Architecture

The Admin module belongs to the Core Layer. It provides administrative
composition primitives (navigation, dashboards, widgets, pages, resources) that
later modules register into, without owning any Filament implementation itself.

Service boundaries:

- `AdminServiceProvider` binds registry contracts only.
- Registries store class references and metadata only.
- `ModuleRegistryServiceProvider` boots module providers in dependency order, so
  `core` is registered before `admin`.

Extension points:

- Later modules register Filament navigation, widgets, pages, and resources
  through the Admin contracts.
- `AdminPanelContract::diagnostics()` exposes a diagnostics hook.

## Database Schema

No migrations or database changes are included.

## APIs

No API endpoints are included.

## Permissions

No permissions are registered or seeded. Registries accept permission keys as
metadata so later modules can attach permission requirements.

## Admin UI

No Filament resources, pages, widgets, or navigation entries are registered.

## Tests

- Admin manifest validates for registry discovery and declares `core` as a
  dependency.
- Admin module exposes no routes, migrations, or Filament resources.
- Admin service provider binds every composition registry.
- Admin registries record panels, navigation (sorted), dashboards, widgets,
  pages, and resources.
- Module registry orders modules dependency-first and detects circular and
  missing dependencies.
- Booted application loads Core before Admin and resolves both modules'
  contracts from the container.
- Module test suites under `modules/*/Tests` are discovered by PHPUnit.

## Implementation Steps

1. Add the Admin module manifest, contracts, registries, and service provider.
2. Add `ModuleRegistryContract::ordered()` with topological ordering and
   dependency validation.
3. Boot module providers in dependency order from
   `ModuleRegistryServiceProvider::boot()`.
4. Harden `ModuleRegistry::all()` against stale/corrupt cache during boot.
5. Register module test directories in `phpunit.xml`.
6. Add ordering fixtures and unit/feature tests.
7. Run the PHP test suite on the target environment.

## Acceptance Criteria

- The Admin module manifest validates and depends on `core`.
- The Admin service provider binds all composition registries.
- Module providers boot in dependency order; Core loads before Admin.
- Circular and missing dependencies are detected and reported.
- Core and Admin contracts resolve from the booted container.
- No Filament resources, routes, migrations, permissions, or commerce features
  are implemented.
