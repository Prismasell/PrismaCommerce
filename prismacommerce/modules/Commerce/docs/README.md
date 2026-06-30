# Commerce Kernel (M1B-01 / M1B-02 / M1B-03)

## Commerce Contracts (M1B-03)

Platform-level commerce **interfaces and shared value objects** (no
implementations). Contracts use public ids + value objects, never Eloquent
models, so they stay stable as modules implement them.

- Value objects (`Support/`): `Address`, `Sku`, `OrderNumber`, `Weight`,
  `Dimensions`, `TaxAmount`, `PriceResult`, `PaymentResult`, `ShippingQuote`.
- Contracts (`Contracts/`): `ProductCatalogContract`, `PricingContract`,
  `InventoryContract`, `CartContract`, `CheckoutContract`, `OrderContract`,
  `PaymentGatewayContract`, `ShippingProviderContract`, `TaxProviderContract`,
  `DiscountContract`, `WebhookPublisherContract`. (`SettingsContract` =
  M1A-07 `SettingsRepositoryContract`; webhooks build on M1A-08.)


## Goal

The Commerce Kernel is the shared runtime for every commerce module. It provides
money primitives, a state machine runner, store context, event-naming helpers,
and an extension registry — **with no persistence, APIs, Filament resources, or
domain modules**. It is the foundation the rest of M1B builds on.

## Database Foundation (M1B-02)

Reusable database **standards and contracts** — no tables are created; each
module owns its tables and adopts these:

- `Support\PublicId` + `Concerns\HasPublicId` — public identifiers separate from
  internal surrogate keys (auto-generated, used as the route key).
- `Database\MigrationMacros` — Blueprint macros `$table->publicId()`,
  `$table->storeId()` (multi-store-ready), `$table->money('total')` (minor-unit
  integer + ISO 4217 currency).
- `Support\Snapshot` + `Contracts\SnapshotableContract` — immutable snapshots.
- `Data\AuditEntry` + `Contracts\AuditableContract` / `AuditRecorderContract`.
- `Data\IdempotencyRecord` + `Contracts\IdempotencyStoreContract` (actor+key).

## Architecture

`modules/Commerce` (Commerce Layer, depends on `core`). Namespace
`Modules\Commerce`. The `CommerceServiceProvider` is register-only (binds
contracts, merges config); it has no boot side-effects and does not touch the
admin panel.

## Primitives & Contracts

### Money (`Support\Money`)
Immutable value object using **integer minor units** + an ISO 4217 currency
code. `add`/`subtract`/`multiply(RoundingMode)`/`compareTo`/sign helpers;
mixing currencies throws `CurrencyMismatchException`. Full currency metadata is
M1B-05.

### StateMachine (`Support\StateMachine`)
Generic, persistence-free transition runner. Modules supply a transition map;
`canTransition` / `transition` / `allowedTransitions` / `states`. Illegal moves
throw `InvalidStateTransitionException`. No domain states are defined here.

### EventName (`Support\EventName`) + `Contracts\CommerceEventContract`
Builds validated, prefixed dotted event names (`commerce.order.created`; prefix
configurable). The contract standardizes the event shape (`name()` + `payload()`).
The kernel does not dispatch events.

### StoreContext (`Contracts\StoreContextContract`)
The current store scope (`storeId`, `currency`, `locale`). The kernel ships
`DefaultStoreContext`, a config-backed single-store placeholder; the real
multi-store implementation is M1B-04.

### ExtensionRegistry (`Contracts\ExtensionRegistryContract`)
In-memory point → handlers registry so plugins extend commerce without editing
core files. Stores registrations only.

### Enums & Exceptions
`Enums\RoundingMode`; `Exceptions\CommerceException` (base) with
`CurrencyMismatchException` and `InvalidStateTransitionException`.

## Configuration

`config/prisma-commerce` (merged from the module): `default_currency`,
`event_prefix`, `rounding_mode`.

## Boundaries (M1B-01)

- No database persistence, migrations, or models.
- No product/cart/order/checkout/payment/shipping/inventory/tax modules.
- No APIs, no Filament resources.
- Existing admin panel is unaffected.

## Tests

Unit tests for the manifest, Money, StateMachine, EventName + event contract,
ExtensionRegistry, and StoreContext.
