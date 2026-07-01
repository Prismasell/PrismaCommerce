<?php

namespace Modules\Product\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Commerce\Contracts\ProductCatalogContract;

/**
 * Public storefront product endpoints. Only active products are exposed, by
 * public id / slug — never internal database ids.
 */
class ProductController
{
    public function index(ProductCatalogContract $catalog): JsonResponse
    {
        return ApiResponse::success($catalog->listProducts(['status' => 'active']));
    }

    public function show(string $slug, ProductCatalogContract $catalog): JsonResponse
    {
        $product = $catalog->findProduct($slug);

        if ($product === null || ($product['status'] ?? null) !== 'active') {
            return ApiResponse::error('Product not found.', null, 404);
        }

        return ApiResponse::success($product);
    }
}
