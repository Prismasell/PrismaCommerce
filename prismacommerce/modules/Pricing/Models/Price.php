<?php

namespace Modules\Pricing\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Commerce\Concerns\HasPublicId;
use Modules\Commerce\Support\Money;

/**
 * A price for a priceable (referenced polymorphically by public id) within a
 * price list: base amount, optional compare-at, and an optional sale price with
 * an optional active window.
 *
 * @property string $public_id
 * @property string $priceable_type
 * @property string $priceable_id
 * @property string $currency
 * @property int $amount_minor
 * @property int|null $compare_at_minor
 * @property int|null $sale_minor
 */
class Price extends Model
{
    use HasPublicId;

    protected $fillable = [
        'price_list_id',
        'priceable_type',
        'priceable_id',
        'currency',
        'amount_minor',
        'compare_at_minor',
        'sale_minor',
        'sale_starts_at',
        'sale_ends_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_minor' => 'integer',
            'compare_at_minor' => 'integer',
            'sale_minor' => 'integer',
            'sale_starts_at' => 'datetime',
            'sale_ends_at' => 'datetime',
        ];
    }

    public function publicIdPrefix(): string
    {
        return 'price';
    }

    public function priceList(): BelongsTo
    {
        return $this->belongsTo(PriceList::class);
    }

    public function amount(): Money
    {
        return new Money((int) $this->amount_minor, $this->currency);
    }

    public function compareAt(): ?Money
    {
        return $this->compare_at_minor !== null
            ? new Money((int) $this->compare_at_minor, $this->currency)
            : null;
    }

    public function sale(): ?Money
    {
        return $this->sale_minor !== null
            ? new Money((int) $this->sale_minor, $this->currency)
            : null;
    }
}
