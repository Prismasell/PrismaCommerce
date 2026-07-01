<?php

namespace Modules\Tax\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A tax rate within a zone for a given tax class.
 *
 * @property string $public_id
 * @property string $tax_class
 * @property float $rate
 * @property bool $inclusive
 * @property int $priority
 */
class TaxRate extends Model
{
    use HasPublicId;

    protected $fillable = ['tax_zone_id', 'tax_class', 'name', 'rate', 'inclusive', 'priority'];

    protected function casts(): array
    {
        return [
            'rate' => 'float',
            'inclusive' => 'boolean',
            'priority' => 'integer',
        ];
    }

    public function publicIdPrefix(): string
    {
        return 'txrate';
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(TaxZone::class, 'tax_zone_id');
    }
}
