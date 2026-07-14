# M1B-15: Checkout Foundation

Fifteenth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends
on M1B-13 (Order) and M1B-14 (Payment & Shipping contracts), and implements the
kernel `CheckoutContract`. This is the milestone that ties the foundation
together.

## Goal

Checkout orchestration from cart to order using the inventory, tax, payment, and
shipping contracts.

## Scope (delivered, `modules/Checkout`)

- `CheckoutService implements CheckoutContract`: `validate` (readiness + stable
  error codes) and `place` (cart → order). No tables of its own — pure
  orchestration over kernel contracts.
- Safe ordering: **reserve stock → take payment → create order → commit** (release
  reservations and create no order on payment rejection).
- Idempotent placement keyed by the checkout key (reuses `Order.source_reference`
  dedupe) — duplicate submits never double-charge or duplicate orders.
- Shipping quote selection (`ShippingRateService`) adds shipping to the order
  total; tax is recomputed against the real shipping destination.
- Storefront API: `POST /store/carts/{cart}/checkout/validate` and
  `POST /store/carts/{cart}/checkout` (`api.idempotent` + `Idempotency-Key`).

### Additive changes to earlier modules

- `InventoryContract::isTracked` (untracked SKUs are sellable and not reserved).
- `OrderService::orderIdForReference` + shipping/payment context in
  `createFromCart` (shipping added to the grand total; both captured in the
  immutable snapshot).

## Merge-gate alignment (frozen checkout acceptance criteria)

- **No oversell**: stock is reserved before order creation and payment; the
  reservation flow (M1B-11) is row-locked.
- **No duplicate orders / double charges**: idempotency key short-circuits and
  order-reference dedupe.
- **Fail-safe**: payment rejection releases reservations and leaves no order.
- **One transition path**: state changes go through the order state machine
  (`pending → confirmed` on paid).

## Out of Scope (enforced)

- No persisted checkout-session state machine (synchronous orchestration).
- No real payment/shipping providers (plugins).
- No admin UI.
- M1B-16 not started.

## Tests

Service: validation states; happy path (order created, stock reserved→committed,
cart expired); paid gateway → confirmed; duplicate key → one order; payment
failure releases reservations, no order; oversell blocked. API: validate
readiness, place creates an order, idempotent replay.

## Next

M1B-16 Search / Read Model Foundation (search indexing contracts, catalog read
models, storefront-safe projections) — not started.
