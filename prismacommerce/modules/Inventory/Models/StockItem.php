<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * Per-SKU stock record. `on_hand` is physical stock; `reserved` is held for
 * in-progress checkouts. Available stock is on_hand minus reserved, floored at
 * zero. Keyed by SKU so inventory is decoupled from the variant table.
 *
 * @property int $on_hand
 * @property int $reserved
 * @property int|null $low_stock_threshold
 */
class StockItem extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'sku',
        'on_hand',
        'reserved',
        'low_stock_threshold',
    ];

    protected $casts = [
        'on_hand' => 'integer',
        'reserved' => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    public function publicIdPrefix(): string
    {
        return 'stk';
    }

    /**
     * Available stock: physical on-hand minus what is reserved, never negative.
     */
    public function available(): int
    {
        return max(0, $this->on_hand - $this->reserved);
    }

    public function isLow(): bool
    {
        return $this->low_stock_threshold !== null
            && $this->available() <= $this->low_stock_threshold;
    }
}
