<?php

namespace Modules\Inventory\Services;

use Illuminate\Support\Facades\DB;
use Modules\Commerce\Contracts\InventoryContract;
use Modules\Commerce\Support\Sku;
use Modules\Inventory\Enums\ReservationStatus;
use Modules\Inventory\Enums\StockMovementType;
use Modules\Inventory\Events\StockLowEvent;
use Modules\Inventory\Exceptions\InsufficientStockException;
use Modules\Inventory\Models\StockItem;
use Modules\Inventory\Models\StockMovement;
use Modules\Inventory\Models\StockReservation;

/**
 * Implements the kernel InventoryContract. Stock is keyed by SKU. The reservation
 * flow (reserve -> commit|release) holds stock before it is committed so
 * concurrent checkouts cannot oversell; every on-hand change is recorded in the
 * append-only movement ledger, and low-stock events fire when availability drops
 * to or below a SKU's threshold. All mutations run in a transaction with a row
 * lock on the stock item.
 */
class InventoryService implements InventoryContract
{
    public function available(Sku $sku, int $quantity = 1): bool
    {
        return $this->availableQuantity($sku) >= $quantity;
    }

    public function availableQuantity(Sku $sku): int
    {
        return StockItem::query()->where('sku', (string) $sku)->first()?->available() ?? 0;
    }

    public function isTracked(Sku $sku): bool
    {
        return StockItem::query()->where('sku', (string) $sku)->exists();
    }

    public function reserve(Sku $sku, int $quantity, string $reference): string
    {
        $this->assertPositive($quantity);

        return DB::transaction(function () use ($sku, $quantity, $reference): string {
            $item = $this->lockItem($sku);

            if ($item === null || $item->available() < $quantity) {
                throw InsufficientStockException::for(
                    (string) $sku,
                    $quantity,
                    $item?->available() ?? 0,
                );
            }

            $item->increment('reserved', $quantity);

            $reservation = StockReservation::query()->create([
                'sku' => (string) $sku,
                'quantity' => $quantity,
                'reference' => $reference,
                'status' => ReservationStatus::Held,
            ]);

            $this->dispatchIfLow($item->refresh());

            return $reservation->public_id;
        });
    }

    public function release(string $reservationId): void
    {
        DB::transaction(function () use ($reservationId): void {
            $reservation = $this->lockHeldReservation($reservationId);

            if ($reservation === null) {
                return;
            }

            $item = $this->lockItem(new Sku($reservation->sku));
            $item?->decrement('reserved', $reservation->quantity);

            $reservation->update(['status' => ReservationStatus::Released]);

            $this->recordMovement($reservation->sku, StockMovementType::Released, 0, $reservation->reference);
        });
    }

    public function commit(string $reservationId): void
    {
        DB::transaction(function () use ($reservationId): void {
            $reservation = $this->lockHeldReservation($reservationId);

            if ($reservation === null) {
                return;
            }

            $item = $this->lockItem(new Sku($reservation->sku));

            if ($item !== null) {
                $item->decrement('on_hand', $reservation->quantity);
                $item->decrement('reserved', $reservation->quantity);
            }

            $reservation->update(['status' => ReservationStatus::Committed]);

            $this->recordMovement(
                $reservation->sku,
                StockMovementType::Committed,
                -$reservation->quantity,
                $reservation->reference,
            );

            if ($item !== null) {
                $this->dispatchIfLow($item->refresh());
            }
        });
    }

    /**
     * Add physical stock for a SKU, creating the stock record if needed. Records
     * a `received` movement. Not part of the kernel contract; the intake path.
     */
    public function receive(Sku $sku, int $quantity, ?string $reference = null): StockItem
    {
        $this->assertPositive($quantity);

        return DB::transaction(function () use ($sku, $quantity, $reference): StockItem {
            $item = StockItem::query()->firstOrCreate(['sku' => (string) $sku]);
            $item->increment('on_hand', $quantity);

            $this->recordMovement((string) $sku, StockMovementType::Received, $quantity, $reference);

            return $item->refresh();
        });
    }

    private function lockItem(Sku $sku): ?StockItem
    {
        return StockItem::query()->where('sku', (string) $sku)->lockForUpdate()->first();
    }

    private function lockHeldReservation(string $reservationId): ?StockReservation
    {
        return StockReservation::query()
            ->where('public_id', $reservationId)
            ->where('status', ReservationStatus::Held->value)
            ->lockForUpdate()
            ->first();
    }

    private function recordMovement(string $sku, StockMovementType $type, int $quantity, ?string $reference): void
    {
        StockMovement::query()->create([
            'sku' => $sku,
            'type' => $type,
            'quantity' => $quantity,
            'reference' => $reference,
        ]);
    }

    private function dispatchIfLow(StockItem $item): void
    {
        if ($item->isLow()) {
            event(StockLowEvent::fromItem($item));
        }
    }

    private function assertPositive(int $quantity): void
    {
        if ($quantity < 1) {
            throw new \InvalidArgumentException('Quantity must be a positive integer.');
        }
    }
}
