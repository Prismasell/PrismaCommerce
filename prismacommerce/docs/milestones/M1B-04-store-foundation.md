# M1B-04: Store Foundation

Fourth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-02 and M1B-03. The first commerce milestone with persistence and an
admin/API surface.

## Goal

Store model/context, default store, store-aware configuration, and the admin/API
baseline.

## Scope (delivered, `modules/Store`)

- `stores` table + `Store` model (`HasPublicId` prefix `store`, default/active
  scopes), module-owned migration, idempotent `DefaultStoreSeeder`.
- `StoreContext` — database-backed `StoreContextContract` (default store →
  public id/currency/locale), safe fallback to config; overrides the M1B-01
  placeholder.
- `GET /api/v1/store` — public store config in the M1A-08 envelope; public id
  only.
- `StoreResource` (Filament, Commerce nav group) gated by `StorePolicy`
  (`stores.view` / `stores.manage`); discovered by the admin panel.

## Merge-gate alignment

- **Database gate**: reversible, indexed, multi-store-ready; no internal IDs
  exposed.
- **API gate**: `/api/v1`, public id, envelope, 404 handling.
- **Plugin/Security gate**: permissions named + seeded + policy-tested; admin
  delegates to the model/policy.

## Out of Scope (enforced)

- No product/cart/order/checkout/payment/shipping/inventory/tax modules.
- No store-scoped settings overrides yet (store carries currency/locale/timezone;
  full per-store setting scoping is a later concern).
- M1B-05 not started.

## Tests

Migration columns; model public id + scopes; idempotent seeder; store context
(default + fallback + DB-backed binding); API envelope + public-id-only + 404;
admin gating (`stores.manage`) + permission aggregation.

## Next

M1B-05 Currency Foundation (currency definitions, minor-unit rules, formatting
contracts, store currency configuration) — not started.
