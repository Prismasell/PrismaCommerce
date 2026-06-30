# M1B-05: Currency Foundation

Fifth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-04. Backend-only — no admin UI, no API.

## Goal

Currency definitions, minor-unit rules, formatting contracts, and store currency
configuration.

## Scope (delivered, `modules/Currency`)

- Config-driven ISO 4217 catalogue (`Config/currencies.php`): per-currency
  minor-unit digits + symbol, an `enabled` set, and a `default`.
- `Data\Currency` value object with minor-unit rules (`toMinor`/`toMajor`/`money`).
- `CurrencyRegistryContract` / `CurrencyRegistry` (get/has/isEnabled/default/
  all/enabled).
- `MoneyFormatterContract` / `MoneyFormatter` — deterministic symbol + digit
  formatting.
- `StoreCurrency` — resolves the active store's currency via the kernel store
  context, with default fallback.

## Out of Scope (enforced)

- No currency/exchange-rate tables (definitions are static config).
- No admin UI, no API endpoints.
- No product/cart/order/pricing/tax modules. M1B-06 not started.

## Design notes

- The kernel `Money` stays digit-agnostic (integer minor units); digit rules live
  in `Currency` so the kernel needs no change.
- Store currency resolution uses `StoreContextContract` (kernel), not the Store
  module directly — no hard module coupling.
- Formatting is deterministic for testability; ICU/locale formatting can be added
  later behind `MoneyFormatterContract`.

## Tests

`Currency` minor-unit rules (USD/JPY/BHD); registry lookups + enabled/default;
deterministic formatting (digits, negatives, fallback); store currency
resolution + fallback.

## Next

M1B-06 Pricing Foundation (price lists, product price contracts, compare-at
price, sale windows, price resolution service) — not started.
