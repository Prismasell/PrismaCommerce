# User Module Foundation

## Goal

M1A-06 introduces `modules/User` as the admin user-management foundation. It
depends on the Permission module (and loads after it) and provides:

- Spatie roles on the admin `User` model.
- Filament admin **panel access gating** (`admin.access`).
- Sanctum API token support and an admin **token-scope** registry.
- An **MFA-ready** contract and database columns.
- The Filament **Users** management resource.

It is **admin-only**: there are no customer/storefront accounts or auth
endpoints in the foundation.

## Architecture

The User module belongs to the Core Layer and depends on `permission`. The admin
`User` model lives in `app/Models/User.php`; this module wraps it with traits,
policies, contracts, and the Filament resource.

- `User` uses `HasRoles` (Spatie) and `HasApiTokens` (Sanctum).
- `User implements FilamentUser` — `canAccessPanel()` requires `admin.access`.
  Super Admin bypasses this through the Permission module's `Gate::before`.
- `User implements TwoFactorAuthenticationContract` (MFA-ready).
- `UserPolicy` maps panel actions to `users.*` permissions.

## Database Schema

- `personal_access_tokens` (Sanctum) — published in this milestone.
- `users.two_factor_secret`, `users.two_factor_recovery_codes`,
  `users.two_factor_confirmed_at` — nullable MFA scaffolding columns.

Password and two-factor secret columns are hidden from array/JSON output.

## Token Scopes

`config/prisma-user-tokens` defines the admin token abilities
(`admin:read`, `admin:write`, `users:*`, `roles:*`). The
`TokenAbilityRegistryContract` exposes them. Enforcement on actual admin API
endpoints arrives in M1A-08. No customer token scopes are defined.

## MFA

`TwoFactorAuthenticationContract::hasTwoFactorEnabled()` returns whether a user
has confirmed two-factor. The full enrolment/challenge flow is a later
milestone; this milestone only ships the contract and columns.

## Admin UI

`UserResource` (Access Control group) lists, creates, edits, and deletes admin
users and assigns roles. Gated by `UserPolicy` / `users.*` permissions. The
password field is write-only and never displays the stored hash.

## Seeding

```
php artisan db:seed --class="Modules\\User\\Database\\Seeders\\AdminUserSeeder"
```

Ensures roles/permissions exist and grants `Super Admin` to any existing admin
user without a role (keeps the bootstrap account able to sign in).

## Tests

- Manifest validates; Permission loads before User.
- Guest redirected; user without `admin.access` forbidden; `admin.access` role
  reaches the panel; Super Admin bypass.
- Resource pages render; UserResource gated by `users.view`.
- Password and two-factor secrets never serialized.
- Token-ability registry and MFA contract resolve.

## Acceptance Criteria

- Admin panel requires `admin.access`; unauthenticated/unauthorized blocked.
- Password hashes are never exposed.
- Token-scope foundation and MFA-ready contracts exist.
- No customer accounts or storefront auth endpoints.
