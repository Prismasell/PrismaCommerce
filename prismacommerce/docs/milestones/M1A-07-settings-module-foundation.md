# M1A-07: Settings Module Foundation

## Goal

Provide a database-backed, cached settings registry with typed validation,
public exposure, and export readiness — without any commerce settings.

## Scope

- `modules/Settings`: registry, type validation, storage, caching, export,
  public API, and an admin settings page.
- Setting schemas in code; values in a `settings` table.
- Module-owned permissions (`settings.view`, `settings.manage`) aggregated by
  the Permission seeder.

## Out of Scope

- Commerce settings (tax, payment, shipping, etc.).
- The formal API envelope/versioning/rate limiting (M1A-08).
- Active multi-store behavior (column reserved only).
- Secret storage of any kind.

## Architecture

The Settings module sits in the Core Layer and depends on `core` and
`permission`. Schemas are registered from `Config/settings.php`; values are
read/written through a cached repository validated against the registry.

Permissions are now **module-owned**: the Permission seeder aggregates the
`permissions` arrays from every enabled module manifest, so each module
contributes its own permissions (Settings contributes `settings.*`).

## Database Schema

`settings` (`store_id` default 0, `group`, `key`, `value` JSON, timestamps;
unique on `store_id,key`). Migration: `create_settings_table`.

## APIs

`GET /api/v1/settings/public` — returns public settings only (minimal; M1A-08
formalizes the envelope).

## Permissions

`settings.view`, `settings.manage` (declared in the Settings manifest). Granted
to Super Admin and Administrator via the `*` role grant.

## Admin UI

`Settings → General` page, gated by `settings.manage`, editing the `general`
group (site name, locale, timezone, currency, mail-from name).

## Tests

Manifest · registry (duplicate/unknown-type/secret-key rejection) · type
validation (currency, integer_minor_unit, scalars) · repository
(defaults/round-trip/unknown/invalid/secret/cache-invalidation) · public()
filtering · public API · export (version metadata, no secrets) · permission
aggregation · settings page render + gating.

## Implementation Steps

1. Registry, `SettingDefinition`, type validator, `SecretGuard`.
2. `settings` migration, model, cached repository.
3. Public accessor + `GET /api/v1/settings/public` + exporter.
4. Module-owned permission aggregation in the seeder.
5. Filament `General` settings page (gated) + panel page discovery.
6. Tests and documentation.

## Acceptance Criteria

- Settings registry, validation, cache behavior, export readiness, and secret
  boundaries are enforced.
- Public API returns public settings only.
- No commerce settings are implemented.
