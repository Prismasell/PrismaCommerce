# Inventory Module (M1B-11)

## Goal

The Inventory module owns per-SKU stock, the reservation flow that prevents
overselling, an append-only movement ledger, and low-stock events. It implements
the kernel `InventoryContract`. Depends on the Commerce kernel and the Variant
module (variants carry the SKUs stock is keyed by).

## Architecture

`modules/Inventory` (Commerce Layer, depends on `commerce`, `variant`). Stock is
keyed by **SKU**, not by a variant FK, so inventory stays decoupled from the
catalog and can be sourced/synced independently.

## Models & Schema

- `StockItem` (`stock_items`): public id, **unique SKU**, `on_hand`, `reserved`,
  nullable `low_stock_threshold`. `available() = max(0, on_hand - reserved)`.
- `StockReservation` (`stock_reservations`): public id, sku, quantity, reference,
  `status` (`held` → `committed` | `released`).
- `StockMovement` (`stock_movements`): public id, sku, `type`
  (`received`/`committed`/`released`/`adjusted`), **signed** quantity, reference.
  Append-only audit of on-hand changes.

## Reservation flow (`InventoryService`)

Implements `InventoryContract`. Every mutation runs in a `DB::transaction` with a
`lockForUpdate` on the stock row.

- `available(sku, qty)` / `availableQuantity(sku)` — read availability.
- `reserve(sku, qty, ref)` — checks availability, bumps `reserved`, writes a
  `held` reservation, returns its public id. Throws `InsufficientStockException`
  (a `CommerceException`) if stock is short — checkout cannot oversell.
- `release(reservationId)` — frees `reserved`, marks the reservation `released`.
- `commit(reservationId)` — decrements `on_hand` **and** `reserved`, marks
  `committed`, writes a `committed` movement (stock has left).
- `receive(sku, qty, ref)` — intake helper (not on the contract): adds on-hand
  and records a `received` movement.

`release`/`commit` only act on a `held` reservation, so repeated or late calls
are safe no-ops (idempotent once settled).

## Events

`StockLowEvent` (`commerce.inventory.stock-low`, a `CommerceEventContract`) is
dispatched when a SKU's availability drops to or below its `low_stock_threshold`.

## Out of scope

- No admin UI this milestone (backend contract + persistence only).
- No variant→stock auto-provisioning, backorders, or multi-location stock.

## Tests

Models/migrations + availability math; contract binding; receive/reserve/
release/commit flow; oversell throws; idempotent settle; low-stock event
fires at threshold (and not above it).
