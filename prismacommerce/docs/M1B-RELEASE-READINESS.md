# Prisma Commerce — M1B Commerce Foundation: Release Readiness

Status: **complete** (M1B-01 … M1B-20, roadmap v2.1). **353 tests / 956
assertions passing**, Pint clean.

## What M1B delivers

A modular, API-first commerce foundation on top of the M1A platform foundation.
A headless client can browse the catalog, search, build a cart, check out, and
receive an order confirmation — with pricing, tax, inventory reservations,
payment, shipping, orders, webhooks, and notifications all behind kernel
contracts.

## Modules (commerce phase)

| Milestone | Module(s) | Delivers |
|---|---|---|
| M1B-01..07 | Commerce kernel, Currency, Pricing, Tax | contracts, money/currency, price lists, tax zones |
| M1B-08 | Product | products + media, storefront product API |
| M1B-09 | Catalog | categories/brands |
| M1B-10 | Variant | attributes, options, variants (SKUs), variant pricing |
| M1B-11 | Inventory | stock, movements, reservations, low-stock events |
| M1B-12 | Cart | headless carts, pricing/tax snapshot, idempotent API |
| M1B-13 | Order | order aggregate, numbers, immutable snapshots, state machine |
| M1B-14 | Payment, Shipping | gateway/provider registries + defaults |
| M1B-15 | Checkout | cart→order orchestration (reserve→pay→commit), idempotent |
| M1B-16 | Search | search contract + DB driver, storefront-safe projections |
| M1B-17 | (storefront routes) | categories/brands/variants/order-confirmation APIs |
| M1B-18 | Webhook | signed webhooks, delivery logs, retries, subscriptions |
| M1B-19 | Notification | notification contracts, channels, queued delivery |
| M1B-20 | (regression) | full-path, extension, migration, and security tests |

## Key guarantees (tested)

- **No oversell / no double charge**: checkout reserves stock before payment and
  is idempotent by key; failed payment releases reservations and creates no
  order.
- **Immutable orders**: totals/lines are snapshotted at placement and never
  recompute.
- **Storefront-safe**: only public ids/active data are exposed; internal fields
  (`store_id`, customer id, source reference, raw snapshot) never leak.
- **Signed webhooks**: HMAC-SHA256 with per-subscription secrets; verified +
  tamper-rejected.
- **Extensible without core edits**: payment gateways, shipping providers,
  notification channels, and the search engine are all pluggable via registries /
  contract rebinds.
- **Reversible migrations**: fresh → rollback → re-migrate all succeed.

## Storefront API surface (`/api/v1/store`)

`products(/{slug})` · `products/{slug}/variants` · `variants/{id}` ·
`categories(/{slug})` · `brands(/{slug})` · `search` · `carts` (CRUD + price) ·
`carts/{c}/checkout(/validate)` · `orders/{id}`.

## Compatibility / upgrade notes

- Laravel 13, PHP 8.3, Filament 5. No breaking changes to M1A; commerce modules
  are additive and boot in dependency order via the module registry.
- Kernel contracts added this phase are the stable integration surface — plugins
  and future modules bind against them, not concrete classes.
- Additive contract changes during M1B (e.g. `InventoryContract::isTracked`,
  `SearchIndexContract`, `NotifierContract`): any custom implementation of a
  kernel contract must implement its full current method set.

## Deferred (later phases)

Customer accounts + email recipient resolution; real payment/shipping/search/
notification provider plugins; admin UIs for webhooks/notifications; cart and
customer notification flows; live search engine.
