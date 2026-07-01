<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Commerce\Concerns\HasPublicId;
use Modules\Product\Enums\ProductStatus;
use Modules\Product\Enums\ProductType;

/**
 * A sellable product. Variants/SKUs arrive in M1B-10; until then a product is
 * the priceable unit (priceable_type "product").
 *
 * @property string $public_id
 * @property string $name
 * @property string $slug
 */
class Product extends Model
{
    use HasPublicId;

    protected $fillable = ['store_id', 'name', 'slug', 'type', 'status', 'description'];

    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
            'status' => ProductStatus::class,
        ];
    }

    public function publicIdPrefix(): string
    {
        return 'prod';
    }

    public function media(): HasMany
    {
        return $this->hasMany(ProductMedia::class)->orderBy('position');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ProductStatus::Active->value);
    }
}
