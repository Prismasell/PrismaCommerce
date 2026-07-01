<?php

namespace Modules\Variant\Services;

use Modules\Catalog\Services\CatalogService;
use Modules\Pricing\Services\PriceResolver;
use Modules\Variant\Models\AttributeOption;
use Modules\Variant\Models\ProductVariant;

/**
 * Completes the catalog contract with variant reads. Extends the Catalog module
 * service (categories/brands/filters) and adds findVariant with SKU, attribute
 * options, and the resolved variant price.
 */
class VariantCatalogService extends CatalogService
{
    public function findVariant(string $variantId): ?array
    {
        $variant = ProductVariant::query()
            ->with(['options.attribute', 'product'])
            ->where('public_id', $variantId)
            ->orWhere('sku', strtoupper($variantId))
            ->first();

        if ($variant === null) {
            return null;
        }

        $price = app(PriceResolver::class)->resolve('variant', $variant->public_id);

        return [
            'id' => $variant->public_id,
            'product_id' => $variant->product->public_id,
            'sku' => $variant->sku,
            'options' => $variant->options->map(fn (AttributeOption $option): array => [
                'attribute' => $option->attribute->slug,
                'value' => $option->value,
                'label' => $option->label,
            ])->all(),
            'price' => $price?->toArray(),
        ];
    }
}
