<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Commerce\Concerns\HasPublicId;
use Modules\Order\Enums\OrderStatus;

/**
 * The order aggregate. Orders store immutable snapshots (totals + lines captured
 * at placement) and never recompute from mutable product/pricing/tax records.
 * order status is one of three separate dimensions (with payment_status and
 * fulfillment_status).
 *
 * @property OrderStatus $status
 * @property array<string, mixed> $snapshot
 */
class Order extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'order_number',
        'source_reference',
        'customer_id',
        'currency',
        'status',
        'payment_status',
        'fulfillment_status',
        'subtotal_minor',
        'tax_minor',
        'grand_total_minor',
        'snapshot',
        'placed_at',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'subtotal_minor' => 'integer',
        'tax_minor' => 'integer',
        'grand_total_minor' => 'integer',
        'snapshot' => 'array',
        'placed_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'pending',
        'payment_status' => 'pending',
        'fulfillment_status' => 'unfulfilled',
    ];

    public function publicIdPrefix(): string
    {
        return 'ord';
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasMany<OrderStatusHistory, $this>
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    /**
     * @return HasMany<OrderRefund, $this>
     */
    public function refunds(): HasMany
    {
        return $this->hasMany(OrderRefund::class);
    }
}
