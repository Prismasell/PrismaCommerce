# M1A-10: Theme Foundation Module

## Goal

Establish a safe storefront theme foundation — discovery, manifest validation,
trust/capability model, preview/activation, and safe rendering fallback —
without a marketplace, visual builder, or page builder.

## Scope

- `modules/Theme` (Extension Layer, depends on `core`, `settings`).
- `themes/` directory + `theme.json`.
- ThemeManifest + validation (status/trust/restricted capabilities/structure),
  loader, registry, CompatibilityChecker.
- ThemeManager: active theme via the `theme.active` setting; activate; preview
  (does not activate); safe fallback to the default theme.
- Admin Appearance → Themes page (list + activate + preview), gated.
- Example `themes/default` + test fixtures.

## Out of Scope

- Plugin/theme marketplace, remote install, signing.
- Visual builder / page builder.
- Theme inheritance resolution (the `parent` field is metadata only).
- Storefront rendering pipeline (a later milestone).

## Architecture

Themes are declarative and discovered from `themes/`, separately from modules
and plugins. Capabilities are restricted to presentation; `api`, `permissions`,
`migrations`, and `routes` are rejected, and themes have no service providers.
The active theme slug is stored as the `theme.active` setting (Settings module).

## Database Schema

No new migrations. The active theme is stored via the existing settings table.

## APIs

No new endpoints. The active theme is exposed through the public settings API
(`theme.active`, public).

## Permissions

`themes.view`, `themes.manage` (declared in the manifest, aggregated by the
seeder).

## Admin UI

Appearance → Themes: list, activate, preview. View requires `themes.view`;
activate requires `themes.manage`.

## Tests

Manifest validation · forbidden capabilities rejected · invalid structure
rejected · registry discovery · compatibility · preview ≠ activate · broken
theme falls back safely · admin page gating + activate action.

## Implementation Steps

1. Manifest + enums + loader + registry + compatibility + fixtures.
2. ThemeManager (active/activate/preview/fallback) backed by a setting.
3. Admin Themes page + example default theme + docs.

## Acceptance Criteria

- theme.json validated; status/trust/capability enforced.
- Themes cannot register APIs, permissions, migrations, or routes.
- Preview does not activate; broken themes fail safely.
- No marketplace, visual builder, or page builder.
