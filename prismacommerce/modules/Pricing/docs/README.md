# Pricing Module (M1B-06)

## Goal

The Pricing module owns price lists and price records and resolves the effective
price of a priceable (compare-at, sale windows), implementing the kernel
`PricingContract`. Backend-only (price editing UI arrives with the Product
module, M1B-08).

## Architecture

`modules/Pricing` (Commerce Layer, depends on `commerce`, `currency`). Prices
reference a **priceable** polymorphically by public id, so products/variants
attach later without a schema change.

## Models & Schema

- `PriceList` (`price_lists`): public id, nullable `store_id` (multi-store-ready),
  name, unique slug, currency, `is_default`.
- `Price` (`prices`): public id, `price_list_id`, `priceable_type`/`priceable_id`,
  currency, `amount_minor`, nullable `compare_at_minor`, nullable `sale_minor`,
  nullable `sale_starts_at`/`sale_ends_at`. Unique per list + priceable + currency.

`DefaultPriceListSeeder` creates one default price list.

## Resolution

`PriceResolver::resolve(type, id, currency?, at?)` returns a kernel `PriceResult`:

- **base** = the list amount.
- **sale** = the sale price if `sale_starts_at`/`sale_ends_at` window is active at
  `at` (defaults to now).
- **final** = sale ?? base.
- **compareAt** = the compare-at ("was") price (added to `PriceResult` here).

`PricingService` implements `PricingContract::resolve(variantId, …)` and throws
`PriceNotFoundException` when no price exists.

## Tests

Tables/columns; models + relations + money accessors; resolver (base, compare-at,
sale in/out of window, unknown priceable); contract binding + throw.

## Boundaries

- No admin UI or API (Product module adds price management).
- Prices store minor units + currency (matching `Money`); multi-store-ready.
