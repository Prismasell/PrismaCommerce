<?php

namespace Modules\Store\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A store (sales channel). MVP is single-store, but the schema and model are
 * multi-store-ready: exactly one store is flagged is_default.
 *
 * @property string $public_id
 * @property string $name
 * @property string $slug
 * @property string $currency
 * @property string $locale
 * @property string $timezone
 * @property bool $is_default
 * @property bool $is_active
 */
class Store extends Model
{
    use HasPublicId;

    protected $fillable = [
        'name',
        'slug',
        'currency',
        'locale',
        'timezone',
        'is_default',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function publicIdPrefix(): string
    {
        return 'store';
    }

    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
