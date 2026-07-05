<?php

namespace Modules\Inventory\Events;

use Modules\Commerce\Contracts\CommerceEventContract;
use Modules\Commerce\Support\EventName;
use Modules\Inventory\Models\StockItem;

/**
 * Dispatched when a SKU's available stock falls to or below its low-stock
 * threshold. A commerce domain event (commerce.inventory.stock-low) that
 * downstream listeners (notifications, reordering) can subscribe to.
 */
class StockLowEvent implements CommerceEventContract
{
    public function __construct(
        public readonly string $sku,
        public readonly int $available,
        public readonly int $threshold,
    ) {}

    public static function fromItem(StockItem $item): self
    {
        return new self($item->sku, $item->available(), (int) $item->low_stock_threshold);
    }

    public function name(): string
    {
        return EventName::make('inventory', 'stock-low');
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return [
            'sku' => $this->sku,
            'available' => $this->available,
            'threshold' => $this->threshold,
        ];
    }
}
