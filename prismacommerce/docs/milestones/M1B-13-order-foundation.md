# M1B-13: Order Foundation

Thirteenth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends
on M1B-12 (orders are placed from a priced cart) and implements the kernel
`OrderContract`.

## Goal

Order aggregate, order numbers, order items, immutable snapshots, and the order
state machine.

## Scope (delivered, `modules/Order`)

- `orders` (unique order_number, unique source_reference, currency, status +
  separate payment_status/fulfillment_status, totals minor, immutable snapshot
  JSON, placed_at), `order_items` (per-line snapshot), `order_status_history`
  (append-only), `order_refunds` — module-owned migrations; `Order` / `OrderItem`
  / `OrderStatusHistory` / `OrderRefund` models; `OrderStatus` enum.
- `OrderService implements OrderContract`: `find` / `transition` / `cancel` /
  `refund`, plus `createFromCart` (checkout will call it in M1B-15). Immutable
  order + line snapshots captured at placement; sequential order numbers
  (`OrderNumberGenerator`); state via the frozen order state machine
  (`OrderStateMachine` over the kernel `StateMachine`) with append-only history
  and versioned events (`OrderPlacedEvent`, `OrderStateChangedEvent`).
- Reference-based idempotent placement (no duplicate orders); validated refund
  requests.

## Merge-gate alignment

- **Database**: reversible, indexed; unique order number; public ids only; JSON
  snapshots per the Database Standards.
- **State machine**: matches the frozen Commerce State Machines contract
  (pending/confirmed/processing/completed/cancelled/closed; order status separate
  from payment/fulfillment); transitions validate, record history, and emit
  events after the durable change.
- **Immutability**: totals/lines never recompute from mutable records (verified
  by a test that mutates a price after placement).

## Out of Scope (enforced)

- No payment capture or fulfillment transitions (Payment & Shipping contracts,
  M1B-14); those dimensions keep default values.
- No checkout orchestration / cart locking (M1B-15).
- No admin/storefront API (orders are created by checkout).
- M1B-14 not started.

## Tests

Models/migrations; createFromCart (items, number, history, placed event, dedupe);
snapshot immutability; legal transitions (history + events); illegal transition
rejected; cancel with reason; refund request + amount validation.

## Next

M1B-14 Payment & Shipping Contracts (payment gateway contracts, shipping
method/rate contracts, plugin registration) — not started.
