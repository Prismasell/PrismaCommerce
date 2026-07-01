<?php

namespace Modules\Variant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A product attribute (e.g. Color, Size).
 *
 * @property string $public_id
 * @property string $name
 * @property string $slug
 */
class Attribute extends Model
{
    use HasPublicId;

    protected $fillable = ['name', 'slug', 'position'];

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    public function publicIdPrefix(): string
    {
        return 'attr';
    }

    public function options(): HasMany
    {
        return $this->hasMany(AttributeOption::class)->orderBy('position');
    }
}
