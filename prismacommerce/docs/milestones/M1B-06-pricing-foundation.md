# M1B-06: Pricing Foundation

Sixth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-05. Backend-only — no admin UI, no API (price management arrives with the
Product module).

## Goal

Price lists, product price records, compare-at price, sale windows, and the
price resolution service implementing the `PricingContract`.

## Scope (delivered, `modules/Pricing`)

- `price_lists` and `prices` tables (module-owned migrations, M1B-02 macros).
- `PriceList` / `Price` models (public ids, money accessors, polymorphic
  priceable reference); `DefaultPriceListSeeder`.
- `PriceResolver` — base + compare-at + active-sale-window resolution → kernel
  `PriceResult`.
- `PricingService implements PricingContract`; `PriceNotFoundException`.
- Additive, nullable `compareAt` on the kernel `PriceResult` value object.

## Out of Scope (enforced)

- No product/variant models yet (M1B-08) — prices reference a priceable by
  public id string.
- No admin UI, no API endpoints.
- M1B-07 not started.

## Design notes

- The kernel `PriceResult` gained a nullable `compareAt` (backward-compatible;
  existing M1B-03 tests unaffected).
- Prices reference priceables polymorphically so the Product module attaches
  without a schema change.
- Money is minor-unit integer + currency, multi-store-ready via `store_id`.

## Tests

Migration columns; models/relations/money accessors; resolver (base, compare-at,
sale in/out of window, unknown priceable); `PricingContract` binding + throw.

## Next

M1B-07 Tax Foundation (tax zone/rate contracts, tax calculation extension points,
tax snapshots) — not started.
