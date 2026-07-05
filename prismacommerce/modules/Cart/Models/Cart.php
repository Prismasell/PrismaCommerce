<?php

namespace Modules\Cart\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Cart\Enums\CartStatus;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A headless cart, addressed by public id and never tied to a Laravel session.
 * A null customer_id is a guest cart. Currency is fixed at creation so all lines
 * price in one currency.
 *
 * @property CartStatus $status
 */
class Cart extends Model
{
    use HasPublicId;

    protected $fillable = [
        'public_id',
        'customer_id',
        'currency',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'status' => CartStatus::class,
        'expires_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'active',
    ];

    public function publicIdPrefix(): string
    {
        return 'cart';
    }

    /**
     * @return HasMany<CartItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function isActive(): bool
    {
        return $this->status === CartStatus::Active;
    }
}
