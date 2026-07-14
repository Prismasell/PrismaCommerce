<?php

namespace Modules\Catalog\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Commerce\Contracts\ProductCatalogContract;

/**
 * Public storefront catalog taxonomy endpoints. Exposes active categories (as a
 * tree) and brands by public id / slug — never internal database ids.
 */
class CatalogStorefrontController
{
    public function categories(ProductCatalogContract $catalog): JsonResponse
    {
        return ApiResponse::success($catalog->categories());
    }

    public function category(string $slug, ProductCatalogContract $catalog): JsonResponse
    {
        $node = $this->findInTree($catalog->categories(), $slug);

        return $node === null
            ? ApiResponse::error('Category not found.', null, 404)
            : ApiResponse::success($node);
    }

    public function brands(ProductCatalogContract $catalog): JsonResponse
    {
        return ApiResponse::success($catalog->brands());
    }

    public function brand(string $slug, ProductCatalogContract $catalog): JsonResponse
    {
        $brand = collect($catalog->brands())->firstWhere('slug', $slug);

        return $brand === null
            ? ApiResponse::error('Brand not found.', null, 404)
            : ApiResponse::success($brand);
    }

    /**
     * @param  array<int, array<string, mixed>>  $nodes
     * @return array<string, mixed>|null
     */
    private function findInTree(array $nodes, string $slug): ?array
    {
        foreach ($nodes as $node) {
            if (($node['slug'] ?? null) === $slug) {
                return $node;
            }

            $found = $this->findInTree($node['children'] ?? [], $slug);

            if ($found !== null) {
                return $found;
            }
        }

        return null;
    }
}
