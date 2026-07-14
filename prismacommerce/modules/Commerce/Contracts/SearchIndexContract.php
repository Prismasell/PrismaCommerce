<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\SearchDocument;

/**
 * Search index operations, engine-agnostic. The default is a database-backed
 * driver; real engines (Meilisearch, Elasticsearch, …) are plugins that re-bind
 * this contract. Callers depend only on the contract, never on an engine.
 */
interface SearchIndexContract
{
    /**
     * Add or replace a document in its index.
     */
    public function index(SearchDocument $document): void;

    /**
     * Remove a single document from an index.
     */
    public function remove(string $index, string $id): void;

    /**
     * Empty an entire index.
     */
    public function flush(string $index): void;

    /**
     * Full-text search within an index, narrowed by exact-match filters. Returns
     * the matching documents' storefront-safe payloads.
     *
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    public function search(string $index, string $query, array $filters = []): array;
}
