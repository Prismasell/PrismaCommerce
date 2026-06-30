<?php

namespace Modules\Commerce\Contracts;

/**
 * Read access to catalog data (products, variants, categories, brands,
 * attributes, media, pricing display) by public id, without exposing mutable
 * product internals. Read models are returned as plain arrays so callers never
 * depend on Eloquent models. Implemented by the Product/Catalog modules.
 */
interface ProductCatalogContract
{
    /**
     * @return array<string, mixed>|null
     */
    public function findProduct(string $productId): ?array;

    /**
     * @return array<string, mixed>|null
     */
    public function findVariant(string $variantId): ?array;

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    public function listProducts(array $filters = []): array;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function categories(): array;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function brands(): array;
}
