<?php

namespace Modules\Catalog\Services;

use Illuminate\Database\Query\Builder as QueryBuilder;
use Modules\Catalog\Models\Brand;
use Modules\Catalog\Models\Category;
use Modules\Product\Models\Product;
use Modules\Product\Services\ProductCatalogService;

/**
 * Enhances the product catalog with categories, brands, and category/brand
 * filtering. Rebinds ProductCatalogContract over the Product module's base
 * implementation; reuses its product read model.
 */
class CatalogService extends ProductCatalogService
{
    public function categories(): array
    {
        return Category::query()->active()->roots()->orderBy('position')->get()
            ->map(fn (Category $category): array => $this->categoryNode($category))
            ->all();
    }

    public function brands(): array
    {
        return Brand::query()->active()->orderBy('name')->get()
            ->map(fn (Brand $brand): array => [
                'id' => $brand->public_id,
                'name' => $brand->name,
                'slug' => $brand->slug,
            ])
            ->all();
    }

    public function listProducts(array $filters = []): array
    {
        $query = Product::query()->with('media');

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['category'])) {
            $categoryId = Category::query()->where('slug', $filters['category'])->value('id');
            $query->whereIn('id', fn (QueryBuilder $q) => $q->select('product_id')
                ->from('category_product')
                ->where('category_id', $categoryId));
        }

        if (isset($filters['brand'])) {
            $brandId = Brand::query()->where('slug', $filters['brand'])->value('id');
            $query->whereIn('id', fn (QueryBuilder $q) => $q->select('product_id')
                ->from('brand_product')
                ->where('brand_id', $brandId));
        }

        return $query->get()->map(fn (Product $product): array => $this->toReadModel($product))->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function categoryNode(Category $category): array
    {
        return [
            'id' => $category->public_id,
            'name' => $category->name,
            'slug' => $category->slug,
            'children' => $category->children()->where('is_active', true)->orderBy('position')->get()
                ->map(fn (Category $child): array => $this->categoryNode($child))
                ->all(),
        ];
    }
}
