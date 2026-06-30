# M1B-03: Commerce Contracts

Third milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-01 and M1B-02. Freezes the platform-level commerce **contracts and shared
value objects** so modules, plugins, APIs, and themes never couple to internal
implementation details. **Interfaces and value objects only — no
implementations, tables, APIs, or Filament.**

## Goal

Core commerce interfaces for catalog, cart, order, checkout, pricing, inventory,
tax, payments, shipping (plus discount and webhook publishing), per the frozen
Commerce Core Contracts.

## Scope (delivered, in `modules/Commerce`)

### Shared value objects (`Support/`)
`Address`, `Sku`, `OrderNumber`, `Weight`, `Dimensions`, `TaxAmount`,
`PriceResult`, `PaymentResult`, `ShippingQuote` (with `Money` from M1B-01).

### Core contracts (`Contracts/`)
- `ProductCatalogContract` — read catalog data by public id (array read models).
- `PricingContract` — resolve base/sale/final price (`PriceResult`).
- `InventoryContract` — availability, reserve/release/commit.
- `CartContract` — session-free cart lifecycle + pricing.
- `CheckoutContract` — validate + idempotent place (cart → order).
- `OrderContract` — read model, state transition, refund, cancel.
- `PaymentGatewayContract` — authorize/capture/purchase/void/refund/callbacks.
- `ShippingProviderContract` — quote/createShipment/track.
- `TaxProviderContract` — line/cart/shipping tax.
- `DiscountContract` — coupon/automatic discount evaluation.
- `WebhookPublisherContract` — publish versioned events.

`SettingsContract` from the standards is already satisfied by M1A-07's
`SettingsRepositoryContract`; the webhook signer/registry come from M1A-08. These
are reused, not redeclared.

## Design rules honored

- Contracts use **public-id strings, value objects, and documented arrays** —
  never Eloquent models — so they stay stable as modules implement them.
- Each contract is owned/implemented by its future module; no implementations or
  bindings here.
- Money is minor-unit integer; addresses/tax are snapshot-ready; multi-store-safe.

## Out of Scope (enforced)

- No implementations, services, models, tables, APIs, or Filament.
- M1B-04 not started. Existing admin panel kept working.

## Tests

Unit: value-object behavior (Address/Sku/OrderNumber/Weight/Dimensions/TaxAmount/
PriceResult/PaymentResult/ShippingQuote) and contract existence + implementability
(anonymous implementations) for all core contracts.

## Next

M1B-04 Store Foundation (store model/context, default store, store-aware config,
admin/API baseline) — not started.
