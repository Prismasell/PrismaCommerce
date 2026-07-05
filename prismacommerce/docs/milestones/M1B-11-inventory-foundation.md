# M1B-11: Inventory Foundation

Eleventh milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends
on M1B-10 (variants carry the SKUs stock is keyed by) and implements the M1B-03
kernel `InventoryContract`.

## Goal

Stock records, an append-only stock movement ledger, the reservation flow that
prevents overselling, and low-stock events.

## Scope (delivered, `modules/Inventory`)

- `stock_items` (unique SKU, on_hand, reserved, low_stock_threshold),
  `stock_reservations` (held → committed | released), `stock_movements`
  (signed, append-only) — module-owned migrations; `StockItem` /
  `StockReservation` / `StockMovement` models.
- `InventoryService implements InventoryContract`:
  `available`/`availableQuantity`/`reserve`/`release`/`commit` plus a `receive`
  intake helper. All row mutations run in a transaction with `lockForUpdate`;
  reservations are taken before stock is committed so checkout cannot oversell.
- `InsufficientStockException` (a `CommerceException`) on short stock.
- `StockLowEvent` (`commerce.inventory.stock-low`) when availability ≤ threshold.

## Merge-gate alignment

- **Database**: reversible, indexed, unique SKU; public ids only.
- **Boundary**: stock keyed by SKU, decoupled from the variant/catalog tables.
- **Concurrency**: reserve/commit/release are row-locked, transactional, and
  idempotent once a reservation settles (guarded by `status = held`).

## Out of Scope (enforced)

- No admin UI (backend contract + persistence only).
- No backorders, multi-location stock, or variant→stock auto-provisioning.
- No storefront inventory API (later milestone).
- M1B-12 not started.

## Tests

Models/migrations + availability math; contract binding; receive/reserve/
release/commit flow; oversell throws; idempotent settle; low-stock event at
threshold (and not above).

## Next

M1B-12 — next roadmap milestone — not started.
