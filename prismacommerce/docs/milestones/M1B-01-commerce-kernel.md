# M1B-01: Commerce Kernel

First milestone of the M1B Commerce Foundation phase (roadmap v2.1, approved and
frozen). Depends on M1A complete.

## Goal

Establish the shared commerce runtime — store context, money primitives, state
machine runner, event/extension registries — without persistence, APIs, Filament
resources, or any commerce domain module.

## Scope (delivered)

- Commerce namespace foundation (`modules/Commerce`, commerce layer, depends core).
- Store context interfaces + single-store placeholder (`StoreContextContract`,
  `DefaultStoreContext`).
- Money primitives (`Support\Money`, integer minor units, `RoundingMode`).
- Shared commerce exceptions (`CommerceException`, `CurrencyMismatchException`,
  `InvalidStateTransitionException`).
- Shared commerce enums (`RoundingMode`).
- State machine runner foundation (`Support\StateMachine`).
- Event naming helper + contract (`Support\EventName`, `CommerceEventContract`).
- Extension registry foundation (`ExtensionRegistryContract`, `ExtensionRegistry`).
- Commerce config foundation (`prisma-commerce`).
- Unit tests and documentation.

## Out of Scope (enforced)

- No database persistence, migrations, or models.
- No product/cart/order/checkout/payment/shipping/inventory/tax modules.
- No APIs. No Filament resources.
- M1B-02 is not started. Existing admin panel kept working.

## Definition of Done

- The milestone installs and tests independently; no future-milestone code needed.
- Public contracts (Money, StateMachine, EventName, registries, store context)
  are stable for downstream modules and plugins.
- Provider is register-only; admin panel and existing 124 tests remain green.
- No persistence, APIs, or Filament introduced.

## Tests

Unit: manifest validation; Money arithmetic/rounding/currency-mismatch;
StateMachine transitions; EventName building/validation + event contract;
ExtensionRegistry; StoreContext placeholder.

## Next

M1B-02 Database Foundation (public IDs, audit/idempotency/snapshot conventions,
migration standards) — not started.
