# Search Module (M1B-16)

## Goal

The Search module owns the engine-agnostic search index contract, a
dependency-free database driver, storefront-safe catalog projections, a catalog
indexer, and the storefront search API. It implements the kernel
`SearchIndexContract`. Depends on the Commerce kernel and the Product module
(catalog reads).

## Architecture

`modules/Search` (Commerce Layer, depends `commerce`, `product`). The kernel
defines `SearchIndexContract` + the `SearchDocument` value object; the module
ships the default database driver. A real engine (Meilisearch, Elasticsearch) is
a plugin that re-binds `SearchIndexContract` — callers (the indexer, the API)
never change.

## Search index contract

`SearchIndexContract`: `index(SearchDocument)`, `remove(index, id)`,
`flush(index)`, `search(index, query, filters)` → array of storefront-safe
payloads. `SearchDocument` = `{index, id, title, body, filters, payload}`.

`DatabaseSearchIndex` (default): stores documents in `search_documents`
(`index` + `doc_id` unique). Full-text via LIKE over `title`/`body`; exact-match
`filters` applied in PHP so it is portable across SQLite/MySQL. Suitable for a
foundation; swap in a real engine for scale.

## Storefront-safe projection

`StorefrontCatalogProjector.projectProduct(readModel)` returns an explicit public
whitelist — `id`, `name`, `slug`, `description`, `price` (`final_minor`,
`currency`, `on_sale`), `image` — and **nothing else** (no `store_id`, internal
ids, status, or mutable internals). `toDocument()` wraps it as a `SearchDocument`
(title = name, body = name + description, `type` filter, payload = projection).

## Catalog indexer

`CatalogIndexer.reindex()` flushes then indexes `listProducts(['status' =>
'active'])` — **active products only**, so drafts/archived never reach the
storefront; returns the count. `indexProduct(id)` refreshes a single product and
**removes** it from the index when it is no longer active. `php artisan
search:reindex` rebuilds the index.

## API (`/api/v1/store/search`)

`GET /store/search?q=&type=` → the matching storefront-safe payloads in the
envelope, with `meta.count`. Only projected data is returned.

## Out of scope

- No real search engine (plugin), no automatic model-observer reindexing
  (reindex is explicit / command-driven), no faceted aggregations beyond simple
  filters, no admin UI.

## Tests

Driver: index/search/replace/filter/remove/flush. Projector: storefront-safe
whitelist + price shape. Indexer: active-only, idempotent reindex, de-index on
archive. API: projected hits for a query, empty for no match, no field leakage.
