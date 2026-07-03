# M1B-10: Attributes & Variants

Tenth milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-08 and M1B-09.

## Goal

Attribute definitions, options, variant contracts, and SKU readiness.

## Scope (delivered, `modules/Variant`)

- `attributes`, `attribute_options`, `product_variants` (unique SKU), and the
  `variant_option` pivot (module-owned migrations); `Attribute` /
  `AttributeOption` / `ProductVariant` models.
- SKU readiness: `ProductVariant` normalizes/validates its SKU via the `Sku`
  value object.
- `VariantCatalogService extends CatalogService`, rebinding
  `ProductCatalogContract` to implement `findVariant` (SKU, attribute options,
  resolved variant price). Variants are the priceable (`priceable_type =
  'variant'`).
- Admin: Filament `AttributeResource` (inline options Repeater) and
  `VariantResource`, gated by `AttributePolicy` / `VariantPolicy`.

## Merge-gate alignment

- **Database**: reversible, indexed, unique SKU; public ids only.
- **Boundary**: products table untouched; variants reference products via FK.
- **Security**: `attributes.*` / `variants.*` permissions named + seeded +
  policy-tested.

## Out of Scope (enforced)

- No storefront variant API endpoints (M1B-17).
- No inventory/stock per variant (M1B-11).
- M1B-11 not started.

## Tests

Models/migrations; variant assembly + SKU normalization; `findVariant`
(sku/options/price) + contract completion; admin gating + permission aggregation.

## Next

M1B-11 Inventory Foundation (stock records, stock movements, reservation
contracts, low-stock events) — not started.
