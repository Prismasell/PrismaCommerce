# Variant Module (M1B-10)

## Goal

The Variant module owns attributes, attribute options, and product variants
(with SKUs), and completes the kernel `ProductCatalogContract` with variant
reads. Depends on the Product, Pricing, and Catalog modules.

## Architecture

`modules/Variant` (Commerce Layer, depends on `commerce`, `product`, `pricing`,
`catalog`). Variants are the priceable unit (`priceable_type = 'variant'`), so
pricing (M1B-06) resolves against them. The `products` table is untouched
(variants reference products via FK on the variant table).

## Models & Schema

- `Attribute` (`attributes`): public id, name, unique slug, position;
  `options()`.
- `AttributeOption` (`attribute_options`): public id, attribute_id, value,
  label, position (unique per attribute+value).
- `ProductVariant` (`product_variants`): public id, product_id, **unique SKU**,
  position, is_default; `options()` (many-to-many attribute options). SKU is
  normalized/validated through the `Sku` value object.
- `variant_option` pivot.

## Catalog contract

`VariantCatalogService extends CatalogService` and **rebinds**
`ProductCatalogContract`, implementing `findVariant(idOrSku)` → `{ id, product_id,
sku, options, price }` (price resolved via the pricing resolver). Category/brand
behaviour from M1B-09 is inherited.

## Admin

**Commerce → Attributes / Variants** — `AttributeResource` (options edited inline
via a Repeater) and `VariantResource` (product, SKU, options), gated by
`AttributePolicy` / `VariantPolicy` (`attributes.*` / `variants.*`).

## Tests

Models/migrations (attributes, options, variants, pivot, unique SKU); variant
assembly + SKU normalization; `findVariant` (sku/options/price) + contract
completion; admin access gating.
