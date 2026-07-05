<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * An immutable order line. Prices are captured at placement (snapshot) and never
 * recomputed, so the historical document is stable even if the variant's price
 * later changes.
 *
 * @property int $quantity
 * @property array<string, mixed> $snapshot
 */
class OrderItem extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'order_id',
        'variant_id',
        'sku',
        'quantity',
        'unit_price_minor',
        'line_subtotal_minor',
        'currency',
        'snapshot',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price_minor' => 'integer',
        'line_subtotal_minor' => 'integer',
        'snapshot' => 'array',
    ];

    public function publicIdPrefix(): string
    {
        return 'oitm';
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
