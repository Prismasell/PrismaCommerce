# M1B-09: Category & Brand

Ninth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-08.

## Goal

Category trees, brands, product assignment, and catalog listing/filter contracts.

## Scope (delivered, `modules/Catalog`)

- `categories` (adjacency-list tree), `brands`, and `category_product` /
  `brand_product` pivots (module-owned migrations); `Category` / `Brand` models.
- Product assignment: many-to-many categories; one brand per product (unique
  pivot). The `products` table is untouched.
- `CatalogService extends ProductCatalogService`, rebinding
  `ProductCatalogContract` to add `categories()` (tree), `brands()`, and
  `category`/`brand` filters on `listProducts`.
- Admin: Filament `CategoryResource` (with parent) and `BrandResource`, gated by
  `CategoryPolicy` / `BrandPolicy`.

## Merge-gate alignment

- **Database**: reversible, indexed, multi-store-ready; public ids only.
- **Boundary**: products table untouched; assignment via pivots.
- **Security**: `categories.*` / `brands.*` permissions named + seeded +
  policy-tested.

## Out of Scope (enforced)

- No storefront category/brand API endpoints (M1B-17).
- Product→category attach UI (relation manager) deferred; assignment model +
  service delivered and tested.
- M1B-10 not started.

## Tests

Models/migrations (tree, pivots); product assignment; catalog service
(tree/brands/filters + contract override); admin gating + permission aggregation.

## Next

M1B-10 Attributes & Variants (attribute definitions, options, variant contracts,
SKU readiness) — not started.
