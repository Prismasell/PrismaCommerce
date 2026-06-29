# M1B-02: Database Foundation

Second milestone of the M1B Commerce Foundation phase (roadmap v2.1). Depends on
M1B-01. Establishes the reusable database **standards and contracts** every
commerce module uses — **no tables are created** (each module owns its tables).

## Goal

Public IDs, audit contracts, idempotency, snapshot conventions, and migration
standards, conforming to the frozen Database Standards.

## Scope (delivered, in `modules/Commerce`)

- **Public IDs** — `Support\PublicId` (prefixed, validated, unique) + the
  `Concerns\HasPublicId` Eloquent trait (auto-generated on create, used as the
  route key). Keeps public identifiers separate from internal surrogate keys.
- **Migration standards** — `Database\MigrationMacros` registering Blueprint
  macros: `$table->publicId()`, `$table->storeId()` (nullable, indexed,
  multi-store-ready), `$table->money('total')` (minor-unit integer + ISO 4217
  currency), matching the M1B-01 `Money` primitive.
- **Snapshot conventions** — `Support\Snapshot` (immutable point-in-time
  capture) + `Contracts\SnapshotableContract`.
- **Audit contracts** — `Contracts\AuditableContract`,
  `Contracts\AuditRecorderContract`, `Data\AuditEntry`.
- **Idempotency** — `Contracts\IdempotencyStoreContract`,
  `Data\IdempotencyRecord` (scoped per actor + key).

## Out of Scope (enforced)

- **No tables/migrations created**, no models, no repositories with persistence.
- No commerce domain modules, APIs, or Filament resources.
- M1B-03 not started. Existing admin panel kept working.
- The M1A-08 cache-backed API idempotency middleware is unchanged; the new
  `IdempotencyStoreContract` is the forward path for a DB-backed store.

## Definition of Done

- Reusable standards/contracts are stable for downstream modules and plugins.
- Migration macros produce standards-compliant columns (verified against a temp
  table); public IDs never expose internal keys.
- No persistence introduced; admin panel and full suite remain green.

## Tests

Unit: PublicId generation/validation; Snapshot capture/round-trip; AuditEntry +
IdempotencyRecord value objects and contract implementability. Feature: the
`HasPublicId` trait (temp table) and the Blueprint macros (temp table).

## Next

M1B-03 Commerce Contracts (catalog, cart, order, checkout, pricing, inventory,
tax, payments, shipping interfaces) — not started.
