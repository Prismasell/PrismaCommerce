<?php

namespace Modules\Cart\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A cart line: a variant (by public id) and a quantity. Prices are not stored on
 * the line — they are resolved fresh in the cart's price() snapshot so the cart
 * always reflects current pricing until checkout captures an order snapshot.
 *
 * @property int $quantity
 */
class CartItem extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'cart_id',
        'variant_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function publicIdPrefix(): string
    {
        return 'citm';
    }

    /**
     * @return BelongsTo<Cart, $this>
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }
}
