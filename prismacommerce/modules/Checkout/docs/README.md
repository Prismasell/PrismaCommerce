# Checkout Module (M1B-15)

## Goal

The Checkout module orchestrates a cart into an order using the inventory, tax,
payment, and shipping contracts, safely and idempotently. It implements the
kernel `CheckoutContract`. Depends on the Commerce kernel plus Cart, Order,
Inventory, Tax, Payment, and Shipping — all reached through their kernel
contracts.

## Architecture

`modules/Checkout` (Commerce Layer). No tables of its own — it is pure
orchestration over the other modules' contracts. The ordering of operations is
the safety guarantee.

## `validate(cartId)`

Returns `{valid, errors, totals}`. Errors (stable codes): `cart_not_found`,
`cart_not_active`, `cart_empty`, `line_unavailable:<sku>`. A line is available
when its SKU is untracked (always sellable) or inventory reports enough stock.

## `place(cartId, payload, idempotencyKey)`

1. **Idempotency** — if an order already exists for `idempotencyKey`
   (`Order.source_reference`), return it immediately: no re-charge, no duplicate.
2. Validate; abort with `CheckoutValidationException` (carries error codes) if
   not ready.
3. Resolve the shipping `Address` from the payload and pick a `ShippingQuote`
   (`ShippingRateService`, chosen `shipping_service` or first) → shipping amount.
4. Point tax at the real destination so the order captures correct tax.
5. **Reserve stock** for every tracked line (`InventoryContract::reserve`, keyed
   by the idempotency key) — before any order or charge, so parallel checkouts
   cannot oversell.
6. Take payment on the grand total (subtotal + tax + shipping) via the selected
   or default gateway (`PaymentGatewayRegistry`).
7. Payment **rejected** (`failed`/`cancelled`) → **release reservations**, throw
   `CheckoutFailedException`. No order is created.
8. Otherwise **create the order** (`OrderService::createFromCart`, reference =
   idempotency key, with shipping + payment context), **commit reservations**,
   transition `pending → confirmed` when the payment is `paid`, and expire the
   cart. Return the order id.

This ordering means a failed payment never leaves committed stock or a stray
order, and duplicate submits never double-charge — the frozen checkout acceptance
criteria.

## API (`/api/v1/store/carts/{cart}/checkout`)

- `POST …/checkout/validate` → readiness (`422` when not valid).
- `POST …/checkout` → place the order; carries `api.idempotent` and uses the
  `Idempotency-Key` header. `201` with the order read model, `422` on validation
  failure (error codes), `402` on payment rejection.

## Out of scope

- No persisted checkout-session state machine (orchestration is synchronous).
- No real payment/shipping providers (plugins); the manual gateway keeps payment
  `pending` for offline confirmation.
- No admin UI.

## Tests

Service: validation states; happy path (order created, stock reserved→committed,
cart expired); paid gateway → confirmed; duplicate key → one order; payment
failure releases reservations and creates no order; oversell blocked. API:
validate readiness, place creates an order, idempotent replay.
