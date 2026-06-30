# Currency Module (M1B-05)

## Goal

The Currency module provides currency definitions, minor-unit rules, money
formatting, and resolution of the active store's currency. Definitions are a
static config catalogue — **no table**. Backend-only (no admin/API).

## Architecture

`modules/Currency` (Commerce Layer, depends on `commerce`). Uses the kernel's
`Money` primitive and `StoreContextContract`.

## Definitions & minor-unit rules

`Config/currencies.php` is the ISO 4217 catalogue (`code => [name, digits,
symbol]`), an `enabled` set, and a `default`. The `Data\Currency` value object
encapsulates the minor-unit rules:

- `toMinor(float $major): int` — e.g. `19.99` → `1999` (USD, 2 digits)
- `toMajor(int $minor): float`
- `money(float $major): Money`

Digit counts vary by currency (USD 2, JPY 0, BHD 3).

## Registry

`CurrencyRegistryContract` / `CurrencyRegistry`: `get`, `has`, `isEnabled`,
`default`, `all`, `enabled` — driven from config.

## Formatting

`MoneyFormatterContract` / `MoneyFormatter`: deterministic display using the
currency's digits and symbol — `$19.99`, `¥1,999`, `-$5.00`, with a code
fallback for unknown currencies. Locale-aware ICU formatting can be layered on
later behind the same contract.

## Store currency

`StoreCurrency` resolves the active store's `Currency` via the kernel store
context, falling back to the default when the store's currency is not defined,
and reports whether the store's currency is enabled.

## Tests

`Currency` minor-unit rules; registry lookups + enabled/default; deterministic
formatting; store currency resolution + fallback.
