<?php

namespace Modules\Pricing\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A named set of prices in a currency (e.g. default retail, wholesale). Exactly
 * one is the default. Multi-store-ready via the nullable store id.
 *
 * @property string $public_id
 * @property string $name
 * @property string $slug
 * @property string $currency
 * @property bool $is_default
 */
class PriceList extends Model
{
    use HasPublicId;

    protected $fillable = ['store_id', 'name', 'slug', 'currency', 'is_default'];

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    public function publicIdPrefix(): string
    {
        return 'plist';
    }

    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }

    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }
}
