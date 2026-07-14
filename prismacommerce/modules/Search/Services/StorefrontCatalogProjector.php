<?php

namespace Modules\Search\Services;

use Modules\Commerce\Support\SearchDocument;

/**
 * Projects a catalog product read model into a storefront-safe shape: an explicit
 * whitelist of public fields only (no store_id, internal ids, draft data, or
 * mutable internals). The projection is what search returns to clients and what
 * gets indexed.
 */
class StorefrontCatalogProjector
{
    public const INDEX = 'products';

    /**
     * @param  array<string, mixed>  $product  A ProductCatalogContract read model.
     * @return array<string, mixed>
     */
    public function projectProduct(array $product): array
    {
        $price = is_array($product['price'] ?? null) ? $product['price'] : null;

        return [
            'id' => $product['id'],
            'name' => $product['name'],
            'slug' => $product['slug'],
            'description' => $product['description'] ?? null,
            'price' => $price === null ? null : [
                'final_minor' => $price['final_minor'] ?? null,
                'currency' => $price['currency'] ?? null,
                'on_sale' => $price['on_sale'] ?? false,
            ],
            'image' => $this->primaryImage($product['media'] ?? []),
        ];
    }

    /**
     * @param  array<string, mixed>  $product
     */
    public function toDocument(array $product): SearchDocument
    {
        $projection = $this->projectProduct($product);

        return new SearchDocument(
            index: self::INDEX,
            id: (string) $product['id'],
            title: (string) $product['name'],
            body: trim(($product['name'] ?? '').' '.($product['description'] ?? '')),
            filters: ['type' => $product['type'] ?? null],
            payload: $projection,
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $media
     */
    private function primaryImage(array $media): ?string
    {
        foreach ($media as $item) {
            if (($item['is_primary'] ?? false)) {
                return $item['path'] ?? null;
            }
        }

        return $media[0]['path'] ?? null;
    }
}
