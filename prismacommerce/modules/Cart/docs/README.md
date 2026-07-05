# Cart Module (M1B-12)

## Goal

The Cart module owns headless guest/customer carts, cart lines, and the
pricing/tax snapshot, exposed over an idempotent storefront API. It implements
the kernel `CartContract`. Depends on the Commerce kernel plus the API, Pricing,
Tax, Inventory, and Variant modules (all composed through their kernel
contracts — no cross-module table coupling).

## Architecture

`modules/Cart` (Commerce Layer). Carts are **headless**: addressed by public id,
never tied to a Laravel session, so the same cart works across web, mobile, and
headless clients. Currency is fixed at creation so every line prices in one
currency. Line prices are **not** stored — they are resolved fresh in `price()`
so the cart always reflects current pricing until checkout captures an immutable
order snapshot (M1B-13/M1B-15).

## Models & Schema

- `Cart` (`carts`): public id, nullable `customer_id` (null = guest), `currency`,
  `status` (`active`/`converted`/`expired`), `expires_at`.
- `CartItem` (`cart_items`): public id, `cart_id` FK, `variant_id` (public id),
  `quantity`. Unique `(cart_id, variant_id)` so re-adding a variant merges
  quantity.

## Service (`CartService implements CartContract`)

- `create(customerId?, currency?)` — currency defaults to the store currency.
- `find(cartId)` — read model (`id`, `customer_id`, `currency`, `status`,
  `items`).
- `addItem` / `updateItem` (qty 0 removes) / `removeItem` — mutate an **active**
  cart; `addItem` validates the variant via `ProductCatalogContract::findVariant`
  and canonicalizes on its public id so SKU/public-id re-adds merge.
- `price(cartId)` — the snapshot: per line resolves the fresh unit price
  (`PricingContract`) and an `available` flag (`InventoryContract`); totals add
  `tax_minor` via `TaxProviderContract::cartTax` against a resolvable destination
  (`config('prisma-commerce.tax_destination')`), zero when none.
- `expire(cartId)` — marks the cart expired.

Missing/expired carts throw `CartNotFoundException`; unknown variants throw
`VariantNotPurchasableException` (both `CommerceException`s).

## API (`/api/v1/store/carts`)

`POST /` · `GET /{cart}` · `GET /{cart}/price` · `POST /{cart}/items` ·
`PATCH /{cart}/items/{item}` · `DELETE /{cart}/items/{item}` — all in the
`{success,data,message,errors,meta}` envelope. Mutating routes carry
`api.idempotent` (M1A-08), so a repeated `Idempotency-Key` replays the first
response instead of applying the change twice.

## Out of scope

- No addresses/shipping/payment (that is Checkout, M1B-15) — tax uses a config
  default destination for now.
- No hard stock reservation on add (reservations are taken at checkout, M1B-15);
  `price()` surfaces availability as a per-line flag only.
- No admin UI (cart is API/headless by design).

## Tests

Models/migrations + per-cart variant uniqueness; contract binding; lifecycle
(create/find/add/update/remove/expire) + merge-on-readd + unknown variant/cart
errors; `price()` totals (pricing, availability, real tax with a zone +
destination); API happy paths, envelope 404/422, and idempotent replay.
