<?php

namespace Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Commerce\Concerns\HasPublicId;
use Modules\Product\Models\Product;

/**
 * A catalog category in an adjacency-list tree (parent_id).
 *
 * @property string $public_id
 * @property string $name
 * @property string $slug
 * @property int|null $parent_id
 */
class Category extends Model
{
    use HasPublicId;

    protected $fillable = ['store_id', 'parent_id', 'name', 'slug', 'position', 'is_active'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function publicIdPrefix(): string
    {
        return 'cat';
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('position');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'category_product');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }
}
