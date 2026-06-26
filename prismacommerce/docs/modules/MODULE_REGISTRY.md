# Prisma Module Registry Foundation

## Architecture

M1A-03 introduces the Prisma-owned module registry contract. It uses filesystem discovery of `module.json` manifests inside `modules/` and exposes typed manifest data through `ModuleRegistryContract`.

The registry is intentionally independent from `nwidart/laravel-modules`. That package may be used later as an internal helper, but Prisma Commerce owns the public module contract.

Core files:

- `config/prisma-modules.php`
- `app/Prisma/Modules/Contracts/ModuleRegistryContract.php`
- `app/Prisma/Modules/Data/ModuleManifest.php`
- `app/Prisma/Modules/ModuleManifestLoader.php`
- `app/Prisma/Modules/ModuleRegistry.php`
- `app/Prisma/Modules/Providers/ModuleRegistryServiceProvider.php`

## Dependency-Ordered Provider Loading

Starting with M1A-04/M1A-05, `ModuleRegistryServiceProvider` boots each enabled
module's declared service providers automatically. This removes the need to list
module providers manually in `bootstrap/providers.php`.

- `ModuleRegistryContract::ordered()` returns enabled manifests in
  dependency-first (topological) order. A module always appears after every
  module listed in its `dependencies` array. Ordering is deterministic: modules
  at the same dependency depth keep their slug-alphabetical order.
- Provider booting runs in `ModuleRegistryServiceProvider::boot()` so the cache
  and config are fully available; providers are registered in `ordered()` order,
  guaranteeing lower layers such as `core` load before dependents such as
  `admin`.
- `ordered()` throws `ModuleDependencyException` when it detects a circular
  dependency or a dependency on a module that is not registered or enabled.
- `ModuleRegistry::all()` reads the discovery cache defensively: because the
  registry is now read during application boot, a stale or corrupt cache entry
  is rebuilt and overwritten instead of being allowed to break the boot.

A module provider class that cannot be found is skipped rather than fatally
failing the container, keeping a misconfigured manifest from bricking the app.

## Database Schema

No database changes are introduced in M1A-03.

The registry is filesystem-first. Admin activation state, install logs, lifecycle events, and database-backed module state are later milestones.

## APIs

No public API endpoints are introduced in M1A-03.

Future API exposure must remain versioned under `/api/v1` and protected according to admin or integration API rules.

## Permissions

No permissions are created by M1A-03.

The manifest supports a `permissions` array so future permission seeding can be module-owned, but this milestone does not seed or hardcode permissions.

## Admin UI

No Filament resources are introduced in M1A-03.

Future admin module listing, enable/disable controls, and health checks belong to later M1A work.

## Tests

M1A-03 adds unit tests for:

- Valid manifest hydration.
- Invalid slug rejection.
- Unknown layer rejection.
- Enabled module discovery.
- Disabled module filtering.
- Missing module directory handling.
- Invalid manifest loader failures.

## Implementation Steps

1. Add `config/prisma-modules.php`.
2. Register `ModuleRegistryServiceProvider`.
3. Bind `ModuleRegistryContract` to `ModuleRegistry`.
4. Discover enabled module manifests from the configured `modules/` path.
5. Cache discovery results with a short configurable TTL.
6. Add test fixture manifests under `tests/Fixtures/modules`.
7. Add unit tests for manifest validation and registry discovery.

## Acceptance Criteria

- Registry can discover enabled module manifests.
- Registry ignores disabled module manifests.
- Registry validates required manifest fields, slugs, and layers.
- Registry can return a manifest by slug.
- No commerce, CMS, plugin, theme, or admin UI features are implemented.
- No database tables or migrations are introduced.
