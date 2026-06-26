# Settings Module Foundation

## Goal

M1A-07 introduces `modules/Settings`: a database-backed, cached settings registry
with typed validation, public exposure, and export readiness. Setting **schemas**
are declared in code (registered by modules); **values** live in the database and
are cached. No business setting is hardcoded; no commerce settings are defined.

## Architecture

The Settings module is in the Core Layer and depends on `core` and `permission`
(it registers the `settings.view` / `settings.manage` permissions and gates its
admin page on `settings.manage`). It loads after the Permission module.

- `SettingDefinition` — immutable schema for one setting (key, group, type,
  default, public, version, description).
- `SettingsRegistryContract` / `SettingsRegistry` — in-memory schema. Rejects
  duplicate keys, unknown types, and secret-like keys.
- `SettingTypeValidator` — validates/casts: string, boolean, integer, float,
  array, **currency** (ISO 4217), **integer_minor_unit** (money in minor units).
- `SettingsRepositoryContract` / `SettingsRepository` — get/set/forget against
  the `settings` table; validates against the registry, rejects unknown keys and
  secret-like values, casts, caches the resolved map and invalidates on write.
- `SettingsExporterContract` / `SettingsExporter` — export values + metadata.
- `SecretGuard` — keeps secrets out of settings (keys and values).

## Database Schema

`settings` table: `store_id` (default 0, multi-store-ready), `group`, `key`,
`value` (JSON-encoded), timestamps. Unique on `(store_id, key)`.

## Caching

The resolved key→value map is cached (`prisma.settings.values`) and invalidated
on every write. Values are plain arrays, safe to cache.

## Public Settings

Settings flagged `public` are exposed (and only those) via:

```
GET /api/v1/settings/public
```

This endpoint is intentionally minimal; M1A-08 formalizes the API envelope,
versioning, and rate limiting.

## Secrets & .env

Credentials must never be stored as settings. The registry rejects secret-like
keys (`*password*`, `*secret*`, `*api_key*`, `*token*`, …) and the repository
rejects secret-like values (PEM keys, provider key formats, `${ENV}` references).
Keep secrets in environment variables.

## Multi-store Readiness

The `store_id` column (default 0 = global) reserves multi-store support. The
foundation operates on the default store only.

## Admin UI

`Settings → General` (gated by `settings.manage`) edits the `general` group. The
form is generated from the registry, so new `general` settings appear
automatically.

## Versioning / Export

Each definition carries a `version`. `SettingsExporter::export()` returns every
setting's value plus `group`, `type`, `public`, and `version` for backup and
future multi-store seeding. Secrets can never appear in an export.

## Tests

Manifest validates · registry register/duplicate/unknown-type/secret-key
rejection · currency + integer-minor-unit validation · repository
defaults/round-trip/unknown-key/invalid-value/secret-value/cache-invalidation ·
public()/public API returns only public settings · export includes version
metadata and excludes secrets · settings page renders for and is gated to
`settings.manage`.

## Acceptance Criteria

- Settings registry, validation, cache, export, and public exposure work.
- Secrets and `.env` values are excluded.
- No commerce settings are defined.
