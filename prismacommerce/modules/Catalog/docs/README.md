# Catalog Module (M1B-09)

## Goal

The Catalog module owns categories (a tree), brands, and product assignment, and
enhances the kernel `ProductCatalogContract` with category/brand data and
filtering. Depends on the Product module (M1B-08).

## Architecture

`modules/Catalog` (Commerce Layer, depends on `commerce`, `product`). Product
assignment uses pivots (`category_product`, `brand_product`) so the `products`
table stays untouched.

## Models & Schema

- `Category` (`categories`): public id, nullable `parent_id` (adjacency-list
  tree), name, unique slug, position, is_active. `roots()`/`active()` scopes,
  `parent`/`children`/`products` relations.
- `Brand` (`brands`): public id, name, unique slug, is_active. `products` (a
  product has at most one brand — enforced by the unique pivot).
- Pivots: `category_product` (many-to-many), `brand_product` (unique product_id).

## Catalog contract

`CatalogService extends ProductCatalogService` and **rebinds**
`ProductCatalogContract`:

- `categories()` — active category tree (id/name/slug/children).
- `brands()` — active brands.
- `listProducts(['category' => slug])` / `['brand' => slug]` — filter products by
  assignment (via pivot subqueries), reusing the product read model.

## Admin

**Commerce → Categories / Brands** — CRUD via `CategoryResource` (with parent
selection) and `BrandResource`, gated by `CategoryPolicy` / `BrandPolicy`
(`categories.*` / `brands.*`).

## Tests

Models/migrations (tree, pivots); product assignment; catalog service
(tree/brands/filters + contract override); admin access gating.

## Follow-up

Product→category attach UI (a Filament relation manager) is a small follow-up;
the assignment data model and service are complete and tested. Storefront
category/brand endpoints arrive with M1B-17.
