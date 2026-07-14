<?php

namespace Modules\Variant\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Variant\Models\ProductVariant;

/**
 * Public storefront variant endpoints: a single variant by public id / SKU, and
 * the variants of a product. Returns the catalog read model (sku, options,
 * resolved price) — never internal database ids.
 */
class VariantStorefrontController
{
    public function show(string $variantId, ProductCatalogContract $catalog): JsonResponse
    {
        $variant = $catalog->findVariant($variantId);

        return $variant === null
            ? ApiResponse::error('Variant not found.', null, 404)
            : ApiResponse::success($variant);
    }

    public function forProduct(string $slug, ProductCatalogContract $catalog): JsonResponse
    {
        $product = $catalog->findProduct($slug);

        if ($product === null || ($product['status'] ?? null) !== 'active') {
            return ApiResponse::error('Product not found.', null, 404);
        }

        $variants = ProductVariant::query()
            ->whereHas('product', fn ($query) => $query->where('public_id', $product['id']))
            ->orderBy('position')
            ->pluck('public_id')
            ->map(fn (string $id): ?array => $catalog->findVariant($id))
            ->filter()
            ->values()
            ->all();

        return ApiResponse::success($variants);
    }
}
