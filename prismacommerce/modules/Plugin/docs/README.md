# Plugin Module Foundation

## Goal

M1A-09 introduces `modules/Plugin`: the foundation for safe, third-party plugins.
It provides plugin discovery, manifest validation, a trust/capability model,
compatibility and dependency diagnostics, and — most importantly — **isolated
booting** so a broken plugin can never crash the platform.

Marketplace, remote install, and package signing are out of scope.

## Architecture

`modules/Plugin` (Extension Layer, depends on `core`) owns the plugin system.
Third-party plugins live in the project `plugins/` directory and are discovered
independently from official modules.

Plugin provider classes autoload via the `Plugins\\` → `plugins/` PSR-4 mapping
(see `composer.json`).

## plugin.json

```json
{
  "name": "Hello World",
  "slug": "hello-world",
  "version": "1.0.0",
  "status": "active",            // active | inactive | disabled
  "trust_level": "official",     // official | verified | community | untrusted
  "capabilities": ["hooks"],     // allowlisted only
  "requires": { "prisma-commerce": ">=1.0.0" },
  "depends": [],
  "providers": ["Plugins\\HelloWorld\\Providers\\HelloWorldServiceProvider"],
  "permissions": []
}
```

Validation rejects missing fields, bad slugs, unknown status/trust values, and
capabilities outside the allowlist.

## Isolation (the safety core)

`PluginManager::boot()` boots **only** plugins that are `active`, compatible with
the platform version, and whose dependencies are satisfied — in dependency
order. **Each plugin boots inside a try/catch.** A throwing plugin is logged and
marked `errored`; it never propagates out to crash the platform or other
plugins. Disabled/inactive/incompatible/missing-dependency plugins never boot.

Runtime states: `booted | inactive | disabled | incompatible | missing-dependency | errored`.

## Security Boundary

- Plugins are confined to `plugins/` and discovered separately from modules.
- Capabilities are allowlisted; unknown capabilities are rejected.
- Plugins are `untrusted` by default.
- There is no API for a plugin to modify core, module, or theme files. True OS
  sandboxing is out of scope; this is an architectural + review boundary.

## Admin

A read-only **Extensions → Plugins** page lists each plugin's name, version,
status, trust level, capabilities, and runtime state. Gated by `plugins.view`.

## Example

`plugins/HelloWorld` is an `official`, `active` example that registers a
harmless `storefront.footer` hook to demonstrate the boot lifecycle.

## Tests

Manifest validation (status/trust/capability/slug) · registry discovery (skips
invalid) · compatibility checks · isolated booting (broken plugin contained,
app stays functional) · disabled/incompatible/missing-dependency never boot ·
admin page access gating.

## Acceptance Criteria

- plugin.json validated; status/trust/capability enforced.
- Compatibility and dependency diagnostics reported.
- Disabled plugins do not boot; a broken plugin does not break Admin/Storefront.
- Plugins are confined to `plugins/`.
- No marketplace, remote install, or signing.
