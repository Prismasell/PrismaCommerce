# Store Module (M1B-04)

## Goal

The Store module is the store/sales-channel foundation. It owns the `stores`
table, the default store, the database-backed store context, and the admin/API
baseline. MVP is single-store but the schema and contracts are multi-store-ready.

## Architecture

`modules/Store` (Commerce Layer, depends on `commerce` and `api`). It implements
the Commerce kernel's `StoreContextContract`, replacing the M1B-01 placeholder.

## Model & Schema

`Store` (`stores` table): `public_id` (prefix `store`), `name`, unique `slug`,
`currency` (ISO 4217), `locale`, `timezone`, `is_default`, `is_active`. Migrations
are module-owned (`loadMigrationsFrom`). Exactly one store is the default.

`DefaultStoreSeeder` idempotently creates a single default store.

## Store Context

`Services\StoreContext` resolves the active default store and exposes its
`storeId()` (public id), `currency()`, and `locale()`. It falls back to config
defaults when no store exists or the table is not migrated, so boot never breaks.
Bound over the kernel placeholder by `StoreServiceProvider`.

## API

`GET /api/v1/store` — public store configuration (public id, name, slug,
currency, locale, timezone) in the standard envelope; `404` envelope when no
store is configured. Exposes the public id only — never the internal database id.

## Admin

**Commerce → Stores** (`/admin/stores`) — list/create/edit stores via
`StoreResource`, gated by `StorePolicy` (`stores.view` / `stores.manage`).

## Tests

Migration columns; model public id + scopes; idempotent seeder; store context
(default + fallback); API envelope + public-id-only; admin access gating.

## Boundaries

- Multi-store-ready schema; no global-only assumptions.
- API/admin never expose internal IDs.
- Admin delegates to the model/policy; no domain rules bypassed.
