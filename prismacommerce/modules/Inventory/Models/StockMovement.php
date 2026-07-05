<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Commerce\Concerns\HasPublicId;
use Modules\Inventory\Enums\StockMovementType;

/**
 * Append-only ledger entry recording a change to on-hand stock. Quantity is
 * signed: positive adds stock, negative removes it. The ledger is the audit
 * trail for how a SKU's on-hand total was reached.
 *
 * @property int $quantity
 * @property StockMovementType $type
 */
class StockMovement extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'sku',
        'type',
        'quantity',
        'reference',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'type' => StockMovementType::class,
    ];

    public function publicIdPrefix(): string
    {
        return 'mvt';
    }
}
