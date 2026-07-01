<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Commerce\Concerns\HasPublicId;

/**
 * A media link (image path/alt) attached to a product. Self-contained for the
 * foundation; a future Media module can supersede it.
 *
 * @property string $public_id
 * @property string $path
 * @property string|null $alt
 */
class ProductMedia extends Model
{
    use HasPublicId;

    protected $table = 'product_media';

    protected $fillable = ['product_id', 'path', 'alt', 'position', 'is_primary'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_primary' => 'boolean',
        ];
    }

    public function publicIdPrefix(): string
    {
        return 'pmedia';
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
