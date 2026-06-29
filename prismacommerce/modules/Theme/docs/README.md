# Theme Module Foundation

## Goal

M1A-10 introduces `modules/Theme`: the foundation for storefront themes. It
provides theme discovery, manifest validation, a trust/capability model,
preview/activation, and a safe rendering fallback. Themes are **declarative**
(views, layouts, sections, assets) and strictly cannot register APIs,
permissions, migrations, or routes.

Marketplace and the visual/page builder are out of scope; theme inheritance is
metadata-only for now.

## Architecture

`modules/Theme` (Extension Layer, depends on `core` and `settings`) owns the
theme system. Storefront themes live in the project `themes/` directory,
discovered separately from modules and plugins. Exactly one theme is active at a
time; the active theme slug is persisted as the `theme.active` setting.

## theme.json

```json
{
  "name": "Default",
  "slug": "default",
  "version": "1.0.0",
  "status": "available",          // available | disabled
  "trust_level": "official",
  "capabilities": ["sections", "layouts", "assets"],
  "supports": ["products", "cart", "checkout", "blog", "pages"],
  "requires": { "prisma-commerce": ">=1.0.0" },
  "parent": null,                 // future inheritance (metadata only)
  "layouts": ["app"],
  "sections": ["header", "footer"]
}
```

### Security boundary
The capability allowlist is presentation-only (`sections, blocks, layouts,
assets, components, templates, settings`). Declaring `api`, `permissions`,
`migrations`, or `routes` is **rejected** — themes cannot register them. Themes
have no service providers and run no arbitrary code.

## Preview vs Activation

- `ThemeManager::activate($slug)` validates and **persists** the active theme.
- `ThemeManager::preview($slug)` validates the theme and returns it **without**
  changing the active theme. Previewing never activates.
- `ThemeManager::resolveActiveTheme()` returns the active theme, or **falls back
  to the default theme** when the active one is missing, disabled, or
  incompatible — so a broken theme fails safely.

Only `available`, compatible themes can be activated or previewed.

## Admin

**Appearance → Themes** lists installed themes with their status, trust,
supports, and the active theme. Authorized admins can **Activate** or **Preview**
(view requires `themes.view`; activate requires `themes.manage`).

## Example

`themes/default` is the official default storefront theme (a base layout under
`views/layouts/app.blade.php`). Storefront rendering wiring is a later milestone.

## Tests

theme.json validation (status/trust/capability/slug) · forbidden capabilities
(api/permissions/migrations/routes) rejected · invalid structure rejected ·
registry discovery (skips invalid) · compatibility · preview does not activate ·
broken theme falls back safely · admin page access gating + activate action.

## Acceptance Criteria

- theme.json validated; status/trust/capability enforced.
- Themes cannot register APIs, permissions, migrations, or routes.
- Preview does not activate; broken theme fails safely.
- Compatibility and parent metadata are surfaced.
- No marketplace, visual builder, or page builder.
