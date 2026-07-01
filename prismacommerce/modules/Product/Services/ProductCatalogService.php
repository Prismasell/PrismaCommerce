<?php

namespace Modules\Product\Services;

use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Pricing\Services\PriceResolver;
use Modules\Product\Models\Product;

/**
 * Implements the kernel ProductCatalogContract with array read models keyed by
 * public id, including resolved pricing and media. Variants (findVariant) arrive
 * in M1B-10; categories/brands arrive in M1B-09.
 */
class ProductCatalogService implements ProductCatalogContract
{
    public function __construct(
        private readonly PriceResolver $prices,
    ) {}

    public function findProduct(string $productId): ?array
    {
        $product = Product::query()
            ->with('media')
            ->where('public_id', $productId)
            ->orWhere('slug', $productId)
            ->first();

        return $product ? $this->toReadModel($product) : null;
    }

    public function findVariant(string $variantId): ?array
    {
        return null;
    }

    public function listProducts(array $filters = []): array
    {
        $query = Product::query()->with('media');

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->get()->map(fn (Product $product): array => $this->toReadModel($product))->all();
    }

    public function categories(): array
    {
        return [];
    }

    public function brands(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function toReadModel(Product $product): array
    {
        $price = $this->prices->resolve('product', $product->public_id);

        return [
            'id' => $product->public_id,
            'name' => $product->name,
            'slug' => $product->slug,
            'type' => $product->type->value,
            'status' => $product->status->value,
            'description' => $product->description,
            'price' => $price?->toArray(),
            'media' => $product->media->map(fn ($media): array => [
                'id' => $media->public_id,
                'path' => $media->path,
                'alt' => $media->alt,
                'is_primary' => $media->is_primary,
            ])->all(),
        ];
    }
}
