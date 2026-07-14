<?php

namespace Modules\Search\Services;

use Modules\Commerce\Contracts\ProductCatalogContract;
use Modules\Commerce\Contracts\SearchIndexContract;

/**
 * Builds and maintains the catalog search index. Reads active products through
 * the catalog contract, projects them to storefront-safe documents, and writes
 * them to the search index. Only active products are indexed, so drafts and
 * archived products never reach the storefront.
 */
class CatalogIndexer
{
    public function __construct(
        private readonly ProductCatalogContract $catalog,
        private readonly SearchIndexContract $search,
        private readonly StorefrontCatalogProjector $projector,
    ) {}

    /**
     * Rebuild the products index from scratch. Returns the number of documents
     * indexed.
     */
    public function reindex(): int
    {
        $this->search->flush(StorefrontCatalogProjector::INDEX);

        $count = 0;

        foreach ($this->catalog->listProducts(['status' => 'active']) as $product) {
            $this->search->index($this->projector->toDocument($product));
            $count++;
        }

        return $count;
    }

    /**
     * Index or refresh a single product by public id / slug. Removes it from the
     * index when it is no longer active.
     */
    public function indexProduct(string $productId): void
    {
        $product = $this->catalog->findProduct($productId);

        if ($product === null || ($product['status'] ?? null) !== 'active') {
            $this->search->remove(StorefrontCatalogProjector::INDEX, $productId);

            return;
        }

        $this->search->index($this->projector->toDocument($product));
    }
}
