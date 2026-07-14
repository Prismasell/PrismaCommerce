# M1B-20: M1B Stabilization

Twentieth and final milestone of the M1B Commerce Foundation phase (roadmap
v2.1). A hardening/regression pass — no new feature module.

## Goal

Full regression, docs, upgrade notes, compatibility review, and release
readiness.

## Scope (delivered)

Cross-cutting regression tests under `tests/Feature`:

- **Commerce path** (`CommercePathRegressionTest`): the full storefront flow over
  HTTP — catalog + search → cart → checkout → order confirmation — exercising
  pricing, inventory reserve/commit, tax, shipping, payment, the order snapshot,
  and notifications, including idempotent re-submission.
- **Plugin extension** (`PluginExtensionRegressionTest`): payment gateway,
  shipping provider, and notification channel registration, plus a search-engine
  rebind — all without editing core.
- **Migration integrity** (`MigrationIntegrityTest`): fresh migrate → rollback →
  re-migrate all succeed (every `down()` is safe).
- **Security** (`SecurityRegressionTest`): admin API auth (401 envelope),
  public-id-only exposure (no `store_id`/internal fields), order confirmation
  leakage guard, and webhook signature verify/tamper.

Plus the release-readiness overview: [M1B Release Readiness](../M1B-RELEASE-READINESS.md).

## Release readiness

- **353 tests / 956 assertions passing**; Pint clean.
- 24 commerce/foundation modules boot in dependency order; the full commerce path
  works end to end over the storefront API.
- All extension points (payment, shipping, notifications, search, plugins,
  themes) accept plugin registrations/rebinds without core edits.
- Migrations are reversible; public ids only; webhooks signed; admin gated.

## Out of Scope

- No new features. Deferred items (customer accounts, real
  payment/shipping/search/notification provider plugins, admin UIs for
  webhooks/notifications, cart/customer notification flows) belong to later
  phases.

## Result

M1B Commerce Foundation (M1B-01 … M1B-20) is complete.
