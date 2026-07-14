# Payment Module (M1B-14)

## Goal

The Payment module owns the payment-gateway extension point, normalized payment
and refund states, and a built-in manual/offline gateway. It implements the
kernel `PaymentGatewayContract` (via the manual gateway) and gives plugins a
registration surface. Depends on the Commerce kernel only — no DB, no UI.

## Architecture

`modules/Payment` (Commerce Layer, depends `commerce`). The module ships
**contracts and registration**, not real provider integrations. Stripe/PayPal/etc.
are plugins that register against `PaymentGatewayRegistry`.

## Normalized states

- `PaymentStatus` (frozen): `pending`, `requires_action`, `authorized`,
  `partially_captured`, `paid`, `failed`, `cancelled`, `refunded`,
  `partially_refunded`.
- `RefundStatus` (frozen): `requested`, `approved`, `processing`, `succeeded`,
  `failed`, `cancelled`.
- `PaymentStatusNormalizer` maps a provider's raw status onto a `PaymentStatus`
  (provider-supplied map, then a direct match, then a safe `pending` fallback).
  Raw provider status is preserved as metadata — the platform never depends on a
  provider's vocabulary.

## Gateway registry (`payment.gateways` extension point)

`PaymentGatewayRegistry` — `register(code, gateway, default?)`, `has`, `get`,
`default`, `defaultCode`, `codes`. Gateways may be instances or
container-resolvable class strings. Every registration is mirrored into the
shared `ExtensionRegistry` point `payment.gateways`. `PaymentGatewayContract`
resolves to the default gateway for convenience.

## Built-in manual gateway

`ManualPaymentGateway` (code `manual`, the default): offline payment (bank
transfer, COD, pay-on-invoice). `purchase` → `pending`, `authorize` →
`requires_action`, `capture` → `paid`, `void` → `cancelled`, `refund` →
`refunded`; `verifyCallback` normalizes an inbound status. Returns normalized
`PaymentResult`s with a generated `pay_…` reference.

## Out of scope

- No real provider gateways (plugins), no payment persistence/transactions (that
  arrives with checkout/payment processing), no admin/API UI.

## Tests

Default-gateway registration + resolution; plugin registration by code;
extension-point recording; unknown-gateway error; manual-gateway op→status
mapping; callback normalization; normalizer map + fallback.
