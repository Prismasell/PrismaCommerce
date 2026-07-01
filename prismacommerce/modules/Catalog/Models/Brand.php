<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Commerce\Concerns\HasPublicId;
use Modules\Product\Models\Product;

/**
 * A product brand. A product has at most one brand (enforced by the pivot's
 * unique product_id).
 *
 * @property string $public_id
 * @property string $name
 * @property string $slug
 */
class Brand extends Model
{
    use HasPublicId;

    protected $fillable = ['store_id', 'name', 'slug', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function publicIdPrefix(): string
    {
        return 'brand';
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'brand_product');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
