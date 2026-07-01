# M1B-08: Product Foundation

Eighth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-06. The first commerce catalog milestone with an admin screen and a public
storefront API.

## Goal

Product entity, product types, product status, media links, and the admin/API
product base.

## Scope (delivered, `modules/Product`)

- `products` + `product_media` tables (module-owned migrations); `Product` /
  `ProductMedia` models; `ProductType` / `ProductStatus` enums.
- `ProductCatalogService implements ProductCatalogContract` — array read models
  with resolved price (via the M1B-06 resolver, `priceable_type = 'product'`) and
  media; `findVariant` → null (M1B-10), `categories`/`brands` → [] (M1B-09).
- Public storefront API: `GET /api/v1/store/products`,
  `GET /api/v1/store/products/{slug}` (active only, envelope, public ids).
- Admin: Filament `ProductResource` (Commerce group) gated by `ProductPolicy`.

## Merge-gate alignment

- **Database**: reversible, indexed, multi-store-ready; public ids only.
- **API**: `/api/v1`, envelope, active-only exposure, 404 handling.
- **Security**: `products.*` permissions named + seeded + policy-tested.

## Out of Scope (enforced)

- No variants/SKUs (M1B-10) — a product is the priceable unit for now.
- No categories/brands (M1B-09).
- No full pagination/filtering on the list endpoint yet (active products only).
- M1B-09 not started.

## Tests

Models/migrations/enums/media; catalog read models (price + placeholders);
storefront API (active only, 404); admin gating + permission aggregation.

## Next

M1B-09 Category & Brand (category trees, brands, product assignment,
listing/filter contracts) — not started.
