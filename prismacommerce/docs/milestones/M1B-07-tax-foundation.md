# M1B-07: Tax Foundation

Seventh milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-05 and M1B-06. Backend-only — no admin UI, no API.

## Goal

Tax zone/rate contracts, tax calculation extension points, and tax snapshots.

## Scope (delivered, `modules/Tax`)

- `tax_zones` and `tax_rates` tables (module-owned migrations); `TaxZone` /
  `TaxRate` models; tax class config catalogue.
- `ZoneMatcher` — destination → zone (region-specific preferred).
- `TaxCalculator implements TaxProviderContract` — exclusive/inclusive line tax,
  cart tax, shipping tax, zero-tax fallback; snapshot-ready `TaxAmount`.
- `TaxProviderContract` bound as the swappable extension point.

## Out of Scope (enforced)

- No admin UI, no API.
- No products/cart/order integration yet (tax operates on Money + Address +
  tax class; catalog/cart pass a class later).
- M1B-08 not started.

## Design notes

- Tax operates on kernel value objects (`Money`, `Address`, `TaxAmount`), so it
  is independent of catalog/cart/order.
- Inclusive tax extracts tax from the gross using integer minor-unit math.
- Snapshots: `TaxAmount` carries class/rate/inclusive/base/amount and is
  `toArray`/`Snapshot`-ready.
- Extension: rebinding `TaxProviderContract` swaps the calculator (plugin-safe).

## Tests

Tables; zone matching; exclusive/inclusive line tax; zero-tax fallback; cart and
shipping tax; contract binding.

## Next

M1B-08 Product Foundation (product entity, types, status, media links,
admin/API product base) — not started.
