# M1B-17: Storefront APIs

Seventeenth milestone of the M1B Commerce Foundation phase (roadmap v2.1).
Completes the public storefront read/write surface for headless/mobile clients.

## Goal

Public catalog, product, cart, checkout, and order confirmation APIs.

## Scope (delivered)

Rounds out the storefront surface with the endpoints that were still missing
(product, cart, checkout, and search shipped in M1B-08/12/15/16). New,
module-owned storefront routes:

- **Catalog** (`modules/Catalog`): `GET /store/categories`,
  `GET /store/categories/{slug}` (active tree), `GET /store/brands`,
  `GET /store/brands/{slug}`.
- **Variants** (`modules/Variant`): `GET /store/variants/{idOrSku}`,
  `GET /store/products/{slug}/variants` (active products only).
- **Order confirmation** (`modules/Order`): `GET /store/orders/{orderId}` — the
  order's public id is the view capability; returns a storefront-safe projection
  (no customer id, source reference, or raw snapshot).

## Full storefront surface (`/api/v1/store`)

- `GET products`, `GET products/{slug}` (M1B-08)
- `GET products/{slug}/variants`, `GET variants/{idOrSku}` (M1B-17)
- `GET categories(/{slug})`, `GET brands(/{slug})` (M1B-17)
- `GET search` (M1B-16)
- `POST carts`, `GET carts/{cart}`, `GET carts/{cart}/price`, item
  `POST/PATCH/DELETE` (M1B-12)
- `POST carts/{cart}/checkout/validate`, `POST carts/{cart}/checkout` (M1B-15)
- `GET orders/{order}` (M1B-17)

## Merge-gate alignment

- **Read through contracts**: all new endpoints resolve `ProductCatalogContract`
  / `OrderContract`; no direct model coupling across modules.
- **Storefront-safe**: active-only taxonomy/variants; order confirmation is an
  explicit public whitelist — verified by tests that internal fields never leak.
- **Public ids only**: everything is addressed by public id / slug.

## Out of Scope (enforced)

- No new write endpoints (cart/checkout already own those).
- No auth/customer accounts (order id is the confirmation capability for now).
- No admin UI.
- M1B-18 not started.

## Tests

Catalog: category tree (active only) + nested lookup + 404; brands list/detail.
Variants: by id/SKU, per-product list, 404s. Order confirmation: storefront-safe
projection (no leakage) + 404.

## Next

M1B-18 Commerce Webhooks (signed commerce webhooks, delivery logs, retries, event
subscriptions) — not started.
