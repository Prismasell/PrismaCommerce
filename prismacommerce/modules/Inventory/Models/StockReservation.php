<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Commerce\Concerns\HasPublicId;
use Modules\Inventory\Enums\ReservationStatus;

/**
 * A hold on stock for an in-progress checkout. Created `held`, then transitioned
 * to `committed` (stock leaves) or `released` (stock returns) exactly once.
 *
 * @property int $quantity
 * @property ReservationStatus $status
 */
class StockReservation extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'sku',
        'quantity',
        'reference',
        'status',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'status' => ReservationStatus::class,
    ];

    public function publicIdPrefix(): string
    {
        return 'rsv';
    }
}
