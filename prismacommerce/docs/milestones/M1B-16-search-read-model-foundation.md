# M1B-16: Search / Read Model Foundation

Sixteenth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends
on M1B-10 and M1B-15. Introduces the kernel `SearchIndexContract`.

## Goal

Search indexing contracts, catalog read models, and storefront-safe projections.

## Scope (delivered)

Kernel:

- `SearchIndexContract` (`index` / `remove` / `flush` / `search`) and the
  `SearchDocument` value object.

`modules/Search` (depends `commerce`, `product`):

- `DatabaseSearchIndex` — dependency-free default driver (`search_documents`
  table; LIKE search + portable PHP-side filter matching). Bound to
  `SearchIndexContract`.
- `StorefrontCatalogProjector` — projects catalog read models to a public
  whitelist (no `store_id`/internal fields/status).
- `CatalogIndexer` — `reindex()` (active products only) + `indexProduct()`
  (de-indexes non-active); `php artisan search:reindex`.
- Storefront API `GET /api/v1/store/search?q=&type=` returning projected hits.

## Merge-gate alignment

- **Engine-agnostic**: the contract lives in the kernel; the DB driver is the
  default and a real engine can re-bind without touching callers.
- **Storefront-safe**: projections are an explicit public whitelist — verified by
  tests that internal fields (`store_id`, `status`) never appear in a hit.
- **Visibility**: only active products are indexed, so drafts/archived never
  reach storefront search.

## Out of Scope (enforced)

- No real search engine (plugin), no model-observer auto-reindex (explicit /
  command-driven), no faceted aggregations, no admin UI.
- M1B-17 not started.

## Tests

Driver (index/search/replace/filter/remove/flush); projector (whitelist + price
shape); indexer (active-only, idempotent, de-index on archive); API (projected
hits, empty on no match, no field leakage).

## Next

M1B-17 (storefront catalog APIs — categories/brands/variants) — not started.
