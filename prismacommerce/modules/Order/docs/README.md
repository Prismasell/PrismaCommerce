# Order Module (M1B-13)

## Goal

The Order module owns the order aggregate, human-friendly order numbers, order
items, immutable order/line snapshots, and the order state machine. It implements
the kernel `OrderContract`. Depends on the Commerce kernel and the Cart module
(orders are placed from a priced cart snapshot).

## Architecture

`modules/Order` (Commerce Layer, depends on `commerce`, `cart`). Orders store
**immutable snapshots** captured at placement and never recompute totals from
mutable product/pricing/tax records — the historical document is stable forever.
Per the Commerce State Machines contract, **order status is a separate dimension**
from `payment_status` and `fulfillment_status` (the latter two get their own
state machines with the Payment/Shipping contracts, M1B-14+).

## Models & Schema

- `Order` (`orders`): public id, **unique `order_number`**, nullable
  `source_reference` (unique, for idempotent placement), customer_id, currency,
  `status` (default `pending`), `payment_status`, `fulfillment_status`,
  subtotal/tax/grand-total minor, immutable `snapshot` JSON, `placed_at`.
- `OrderItem` (`order_items`): public id, order_id, variant_id, sku, quantity,
  unit/line minor, currency, per-line `snapshot` JSON.
- `OrderStatusHistory` (`order_status_history`): append-only from→to, actor,
  reason — one row per transition.
- `OrderRefund` (`order_refunds`): public id, amount, currency, reason, status
  (`requested`).

## Order state machine

`pending → confirmed → processing → completed → closed`, with `cancelled`
reachable from any pre-completion state (then `→ closed`). Runs on the kernel
`StateMachine`; illegal moves throw `InvalidStateTransitionException`.

## Service (`OrderService implements OrderContract`)

- `createFromCart(cartId, {actor?, reference?})` — **not on the kernel contract**
  (checkout, M1B-15, is the caller). Reads the cart's `price()` snapshot,
  captures immutable order + line snapshots, generates the order number, writes
  the order (`pending`) + items + initial history, and emits `OrderPlacedEvent`
  (`commerce.order.created`) after commit. A repeated `reference` returns the
  existing order — no duplicate orders.
- `find(orderId)` — reads back from stored columns/snapshot; never recomputes.
- `transition(orderId, toState)` — validates via the state machine, updates
  status, writes history, emits `OrderStateChangedEvent` (`commerce.order.<state>`)
  after the durable change.
- `cancel(orderId, reason?)` — transition to `cancelled`.
- `refund(orderId, Money, reason?)` — records a validated refund request
  (amount positive, same currency, ≤ grand total). Payment-integrated refunds
  arrive with M1B-14.

## Out of scope

- No payment capture or fulfillment transitions (M1B-14+); those dimensions keep
  their default values here.
- No checkout orchestration / cart locking (M1B-15).
- No admin/storefront API (orders are created by checkout; read/admin views come
  later).

## Tests

Models/migrations; `createFromCart` (items, order number, initial history,
placed event, reference dedupe); snapshot immutability against later price
changes; legal transitions (history + events); illegal transition rejected;
cancel with reason; refund request + amount validation.
