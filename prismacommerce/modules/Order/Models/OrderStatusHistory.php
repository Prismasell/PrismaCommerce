<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * Append-only record of an order status transition (from -> to), who triggered
 * it, and why. Every order transition writes one row.
 */
class OrderStatusHistory extends Model
{
    use HasPublicId;

    protected $table = 'order_status_history';

    protected $fillable = [
        'public_id',
        'order_id',
        'from_status',
        'to_status',
        'actor',
        'reason',
    ];

    public function publicIdPrefix(): string
    {
        return 'osh';
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
