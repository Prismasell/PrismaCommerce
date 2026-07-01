# Tax Module (M1B-07)

## Goal

The Tax module owns tax zones and rates and computes line/cart/shipping tax,
implementing the kernel `TaxProviderContract`. Backend-only (no admin/API).

## Architecture

`modules/Tax` (Commerce Layer, depends on `commerce`). Tax classes are a config
catalogue; zones and rates are tables.

## Models & Schema

- `TaxZone` (`tax_zones`): public id, name, `country_code`, nullable `region`,
  `priority`.
- `TaxRate` (`tax_rates`): public id, `tax_zone_id`, `tax_class`, name, decimal
  `rate`, `inclusive`, `priority`.

Tax classes (`Config/tax.php`): `standard`, `reduced`, `zero`; a default class
and a shipping tax class.

## Calculation

`ZoneMatcher` matches a destination `Address` to a zone (region-specific
preferred over country-wide). `TaxCalculator` (implements `TaxProviderContract`):

- `lineTax(Money, taxClass, Address)` — exclusive (`amount * rate`) or inclusive
  (tax extracted from the gross); zero when no zone/rate matches.
- `cartTax(lines, Address)` — a `TaxAmount` per line.
- `shippingTax(Money, Address)` — using the configured shipping class.

Results are `TaxAmount` values (class, rate, inclusive, taxable base, amount) —
snapshot-ready per the Database Standards.

## Extension point

`TaxProviderContract` is bound to `TaxCalculator`. Plugins extend taxation by
rebinding the contract to their own provider — no core edits.

## Tests

Tables; zone matching (country-wide, region-specific, none); exclusive/inclusive
line tax; zero-tax fallback; cart/shipping tax; contract binding.
