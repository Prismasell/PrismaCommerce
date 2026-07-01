<?php

namespace Modules\Variant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Commerce\Concerns\HasPublicId;
use Modules\Commerce\Support\Sku;
use Modules\Product\Models\Product;

/**
 * A concrete, sellable variant of a product with its own SKU and a set of
 * attribute options. Variants are the priceable unit (priceable_type "variant").
 *
 * @property string $public_id
 * @property string $sku
 */
class ProductVariant extends Model
{
    use HasPublicId;

    protected $fillable = ['product_id', 'sku', 'position', 'is_default'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_default' => 'boolean',
        ];
    }

    public function publicIdPrefix(): string
    {
        return 'var';
    }

    /**
     * Normalize and validate the SKU through the Sku value object.
     */
    public function setSkuAttribute(string $value): void
    {
        $this->attributes['sku'] = (string) new Sku($value);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(AttributeOption::class, 'variant_option');
    }
}
