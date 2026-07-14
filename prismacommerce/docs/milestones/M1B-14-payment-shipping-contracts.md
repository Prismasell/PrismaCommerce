# M1B-14: Payment & Shipping Contracts

Fourteenth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends
on M1B-13. Delivers the payment and shipping **extension points** the kernel
contracts (`PaymentGatewayContract`, `ShippingProviderContract`) were declared
for, so checkout (M1B-15) can compose them.

## Goal

Payment gateway contracts, shipping method/rate contracts, and plugin
registration.

## Scope (delivered)

`modules/Payment` (depends `commerce`):

- Normalized `PaymentStatus` (9 states) + `RefundStatus` (6 states) enums per the
  frozen Commerce State Machines contract; `PaymentStatusNormalizer`
  (provider-raw → normalized, raw preserved).
- `PaymentGatewayRegistry` — the `payment.gateways` extension point (register by
  code, default, resolve; mirrored into the shared `ExtensionRegistry`).
- Built-in `ManualPaymentGateway` (code `manual`, default) implementing all six
  `PaymentGatewayContract` operations with normalized results.

`modules/Shipping` (depends `commerce`):

- Normalized `ShipmentStatus` (9 states) + `FulfillmentStatus` (5 states) enums.
- `ShippingProviderRegistry` — the `shipping.providers` extension point;
  `ShippingRateService` aggregates quotes across providers.
- Built-in `FlatRateShippingProvider` (code `flat_rate`, default) implementing
  `ShippingProviderContract`.

## Merge-gate alignment

- **Extensibility**: gateways/providers register by code without editing core;
  both are recorded in the shared extension registry.
- **Normalization**: provider vocabularies map onto frozen platform states; raw
  provider data is preserved as metadata.
- **Boundary**: kernel contracts are the only integration surface; a working
  default ships for each so the platform is never without a payment/shipping
  option.

## Out of Scope (enforced)

- No real provider/carrier integrations (they are plugins).
- No payment transactions or shipment records / persistence (no DB this
  milestone).
- No checkout orchestration (M1B-15), no admin/API UI.
- M1B-15 not started.

## Tests

Payment: default registration + resolution, plugin registration, extension-point
recording, unknown-gateway error, manual-gateway op→status mapping, callback
normalization, normalizer fallback. Shipping: default registration + resolution,
plugin registration + extension-point recording, unknown-provider error,
flat-rate quote, rate aggregation.

## Next

M1B-15 Checkout Foundation (orchestration from cart to order using inventory,
tax, payment, and shipping contracts) — not started.
