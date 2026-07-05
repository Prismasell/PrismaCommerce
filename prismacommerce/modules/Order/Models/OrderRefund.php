<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A refund request against an order. At the foundation level this records the
 * refund intent (amount, reason, status); payment-provider-integrated refunds
 * arrive with the Payment contracts (M1B-14+).
 *
 * @property int $amount_minor
 */
class OrderRefund extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'order_id',
        'amount_minor',
        'currency',
        'reason',
        'status',
    ];

    protected $casts = [
        'amount_minor' => 'integer',
    ];

    protected $attributes = [
        'status' => 'requested',
    ];

    public function publicIdPrefix(): string
    {
        return 'ref';
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
