# M1B-12: Cart Foundation

Twelfth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-07 (tax) and M1B-11 (inventory), and implements the kernel `CartContract`.

## Goal

API cart, guest/customer carts, cart lines, pricing/tax snapshots, and idempotent
mutations.

## Scope (delivered, `modules/Cart`)

- `carts` (public id, nullable customer_id, currency, status, expires_at) and
  `cart_items` (public id, cart_id FK, variant_id, quantity; unique per cart) —
  module-owned migrations; `Cart` / `CartItem` models.
- `CartService implements CartContract`: `create` / `find` / `addItem` /
  `updateItem` / `removeItem` / `price` / `expire`. Carts are headless (public id,
  no sessions); mutations act only on active carts and validate variants through
  `ProductCatalogContract`.
- `price()` snapshot: fresh unit prices (`PricingContract`), per-line availability
  (`InventoryContract`), and tax (`TaxProviderContract::cartTax`) against a
  config-default destination — the pricing/tax snapshot.
- Storefront API under `/api/v1/store/carts` (envelope responses); mutating
  routes carry `api.idempotent` (M1A-08) for safe retries.
- `CartNotFoundException` / `VariantNotPurchasableException` (`CommerceException`).

## Merge-gate alignment

- **Database**: reversible, indexed; unique variant per cart; public ids only.
- **Boundary**: pricing/tax/inventory/catalog all reached through kernel
  contracts — no cross-module table access.
- **Headless**: no session dependency; idempotent mutations.

## Out of Scope (enforced)

- No addresses/shipping/payment or order creation (Checkout, M1B-15).
- No hard stock reservation on add (taken at checkout); availability is a
  snapshot flag only.
- No admin UI (API/headless by design).
- M1B-13 not started.

## Tests

Models/migrations + per-cart uniqueness; contract binding; lifecycle +
merge-on-readd + unknown variant/cart errors; `price()` totals (pricing,
availability, real tax with a zone + destination); API happy paths, envelope
404/422, idempotent replay.

## Next

M1B-13 Order Foundation (order aggregate, order numbers, order items, immutable
snapshots, order state machine) — not started.
