<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\Sku;

/**
 * Stock availability and reservation operations. Reservations must be taken
 * before stock is committed so checkout cannot oversell under concurrency.
 * Implemented by the Inventory module (M1B-11).
 */
interface InventoryContract
{
    public function available(Sku $sku, int $quantity = 1): bool;

    public function availableQuantity(Sku $sku): int;

    /**
     * Whether the SKU has a stock record. Untracked SKUs are always sellable and
     * are not reserved during checkout.
     */
    public function isTracked(Sku $sku): bool;

    /**
     * Reserve stock and return the reservation's public id.
     */
    public function reserve(Sku $sku, int $quantity, string $reference): string;

    public function release(string $reservationId): void;

    public function commit(string $reservationId): void;
}
