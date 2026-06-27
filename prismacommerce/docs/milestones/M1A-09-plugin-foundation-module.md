# M1A-09: Plugin Foundation Module

## Goal

Establish a safe plugin foundation — discovery, manifest validation, trust and
capability model, compatibility/dependency diagnostics, and **isolated booting**
— without marketplace, remote install, or signing.

## Scope

- `modules/Plugin` (Extension Layer, depends on `core`).
- `plugins/` directory + `Plugins\\` PSR-4 autoload.
- PluginManifest + validation (status/trust/capability/slug), loader, registry.
- PluginManager: isolated, dependency-ordered booting of active+compatible
  plugins; per-plugin runtime diagnostics.
- CompatibilityChecker (platform version constraint).
- Read-only admin Plugins page (Extensions group), gated by `plugins.view`.
- Example `hello-world` plugin + test fixtures.

## Out of Scope

- Plugin marketplace, remote install, and package signing.
- Plugin settings/API/migration execution (capabilities are declared and
  validated; their execution is layered on later).
- OS-level sandboxing.

## Architecture

Plugins live in `plugins/` and are discovered separately from official modules.
`PluginManager` boots only eligible plugins, each wrapped in try/catch, so a
broken plugin is contained. Plugins are untrusted by default; capabilities are
allowlisted.

## Database Schema

No migrations. Plugin state is derived from manifests at runtime; persisted
activation state is a later milestone.

## APIs

No API endpoints. Plugins may declare an `api` capability for later milestones.

## Permissions

`plugins.view` (declared in the Plugin manifest, aggregated by the seeder).

## Admin UI

Extensions → Plugins (read-only): name, version, status, trust, capabilities,
runtime state.

## Tests

Manifest validation · registry discovery (skips invalid) · compatibility ·
isolated booting (broken contained, app functional) · disabled/incompatible/
missing-dependency never boot · admin page access gating.

## Implementation Steps

1. Manifest + enums + loader + registry + compatibility + fixtures.
2. PluginManager isolated booting + diagnostics.
3. `Plugins\\` autoload + example plugin + admin Plugins page + docs.

## Acceptance Criteria

- plugin.json validated; status/trust/capability enforced.
- Compatibility and dependency diagnostics reported.
- Disabled plugins do not boot; a broken plugin does not break Admin/Storefront.
- Plugins are confined to `plugins/`; cannot modify core/module/theme files.
- No marketplace, remote install, or signing.
