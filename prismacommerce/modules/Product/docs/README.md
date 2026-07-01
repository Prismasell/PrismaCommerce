# Product Module (M1B-08)

## Goal

The Product module owns the product entity (types, status, media links),
implements the kernel `ProductCatalogContract`, and provides the admin/API
product base. Variants/SKUs arrive in M1B-10; categories/brands in M1B-09.

## Architecture

`modules/Product` (Commerce Layer, depends on `commerce`, `api`, `pricing`).
Until variants exist, a product is the **priceable** unit
(`priceable_type = 'product'`), so pricing (M1B-06) resolves against products.

## Models & Schema

- `Product` (`products`): public id, nullable `store_id`, name, unique slug,
  `type` (simple/variable/digital/downloadable), `status` (draft/active/
  archived), description.
- `ProductMedia` (`product_media`): public id, product_id, path, alt, position,
  is_primary. Self-contained media links (a future Media module can supersede).

## Catalog contract

`ProductCatalogService` implements `ProductCatalogContract`:

- `findProduct(idOrSlug)` / `listProducts(filters)` → array read models with the
  resolved `PriceResult` and media.
- `findVariant` → null (M1B-10); `categories`/`brands` → [] (M1B-09).

## API

Public storefront (active products only, public ids only):

- `GET /api/v1/store/products`
- `GET /api/v1/store/products/{slug}` (404 envelope when unknown/inactive)

## Admin

**Commerce → Products** (`/admin/products`) — list/create/edit products via
`ProductResource`, gated by `ProductPolicy` (`products.*`).

## Tests

Models/migrations/enums/media; catalog read models + price + placeholders;
storefront API (active only, 404); admin access gating.
