# Shipping Module (M1B-14)

## Goal

The Shipping module owns the shipping-provider extension point, normalized
shipment/fulfillment states, rate aggregation, and a built-in flat-rate provider.
It implements the kernel `ShippingProviderContract` (via the flat-rate provider)
and gives plugins a registration surface. Depends on the Commerce kernel only —
no DB, no UI.

## Architecture

`modules/Shipping` (Commerce Layer, depends `commerce`). The module ships
**contracts and registration**, not real carrier integrations. UPS/USPS/DHL/etc.
are plugins that register against `ShippingProviderRegistry`.

## Normalized states

- `ShipmentStatus` (frozen): `pending_label`, `label_created`, `shipped`,
  `in_transit`, `out_for_delivery`, `delivered`, `delivery_failed`,
  `returned_to_sender`, `cancelled`.
- `FulfillmentStatus` (frozen): `unfulfilled`, `partially_fulfilled`,
  `fulfilled`, `on_hold`, `cancelled` — the order's fulfillment dimension.

## Provider registry (`shipping.providers` extension point)

`ShippingProviderRegistry` — `register(code, provider, default?)`, `has`, `get`,
`default`, `codes`, `all`. Providers may be instances or container-resolvable
class strings; registrations mirror into the shared `ExtensionRegistry` point
`shipping.providers`. `ShippingProviderContract` resolves to the default provider.

`ShippingRateService.quotes(destination, parcel)` aggregates `ShippingQuote`s
across **every** registered provider so checkout can present the combined option
list.

## Built-in flat-rate provider

`FlatRateShippingProvider` (code `flat_rate`, the default): one configured rate
for all destinations (`prisma-shipping.flat_rate.*` — amount, currency, service,
label). `quote` returns a single `ShippingQuote`; `createShipment` returns a
generated `shp_…` id; `track` returns a normalized status.

## Out of scope

- No real carrier integrations (plugins), no live rating/label/tracking
  persistence, no shipment records, no admin/API UI.

## Tests

Default-provider registration + resolution; plugin registration + extension-point
recording; unknown-provider error; flat-rate configured quote; rate aggregation
across multiple providers.
