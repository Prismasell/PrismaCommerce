<?php

namespace Modules\Tax\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A geographic tax zone matched by country and optional region.
 *
 * @property string $public_id
 * @property string $name
 * @property string $country_code
 * @property string|null $region
 * @property int $priority
 */
class TaxZone extends Model
{
    use HasPublicId;

    protected $fillable = ['name', 'country_code', 'region', 'priority'];

    protected function casts(): array
    {
        return ['priority' => 'integer'];
    }

    public function publicIdPrefix(): string
    {
        return 'txzone';
    }

    public function rates(): HasMany
    {
        return $this->hasMany(TaxRate::class);
    }
}
