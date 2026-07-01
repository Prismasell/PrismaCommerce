<?php

namespace Modules\Variant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A value option for an attribute (e.g. Red for Color).
 *
 * @property string $public_id
 * @property string $value
 * @property string|null $label
 */
class AttributeOption extends Model
{
    use HasPublicId;

    protected $fillable = ['attribute_id', 'value', 'label', 'position'];

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    public function publicIdPrefix(): string
    {
        return 'attropt';
    }

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(Attribute::class);
    }
}
