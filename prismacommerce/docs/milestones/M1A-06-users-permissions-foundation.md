# M1A-06: Users and Permissions Foundation

## Goal

Establish platform **admin** users, roles, permissions, a Sanctum token-scope
foundation, and MFA-ready contracts — without customer accounts or storefront
authentication.

## Scope

- `modules/Permission` — roles, permissions, Super Admin bypass, Role and
  Permission Filament resources, policies.
- `modules/User` — `User` traits (Spatie/Sanctum), admin panel access gating,
  token-scope registry, MFA-ready contract/columns, User Filament resource.
- Migrations: `personal_access_tokens`, two-factor columns on `users`.
- Dependency order: Permission loads before User (via the M1A-05 booting).

## Out of Scope

- Customer/storefront accounts and auth endpoints.
- Full two-factor enrolment/challenge flow (MFA-ready only).
- Admin API endpoints that enforce token scopes (M1A-08).
- Commerce permissions and resources.

## Architecture

Both modules sit in the Core Layer. The admin `User` model stays in
`app/Models/User.php`; the User module wraps it. Authorization uses Laravel
gates/policies backed by spatie/laravel-permission. `Gate::before` grants Super
Admin everything. Filament panel access requires the `admin.access` permission.

Module-owned Filament resources are discovered by the admin panel from
`modules/Permission/Filament/Resources` and `modules/User/Filament/Resources`.

## Database Schema

- `personal_access_tokens` (Sanctum).
- `users.two_factor_secret`, `users.two_factor_recovery_codes`,
  `users.two_factor_confirmed_at` (nullable).

## APIs

No API endpoints are introduced. Sanctum token abilities are defined as a
foundation catalogue for M1A-08.

## Permissions

`admin.access`, `users.view|create|edit|delete`,
`roles.view|create|edit|delete`, `permissions.view`. Default roles: Super Admin,
Administrator, Store Manager, Content Manager, Support Agent.

## Admin UI

Access Control navigation group: Users (CRUD), Roles (CRUD), Permissions
(read-only). All gated by policies.

## Tests

- Permission/User manifests validate; Permission loads before User.
- Seeder creates roles/permissions and is idempotent; Super Admin gets all.
- Guest redirected; no-`admin.access` user forbidden; `admin.access` reaches
  panel; Super Admin bypass.
- Resource pages render; UserResource gated by `users.view`.
- Password and two-factor secrets never serialized.
- Token-ability registry and MFA contract resolve.

## Implementation Steps

1. Permission module: config, provider, seeder, Super Admin `Gate::before`.
2. User module: traits, `canAccessPanel`, token registry, MFA contract.
3. Migrations: Sanctum tokens + two-factor columns.
4. Seed roles/permissions and grant Super Admin to the bootstrap admin.
5. Policies + module Filament resources; wire panel discovery.
6. Tests and documentation.

## Acceptance Criteria

- Platform admin users, roles, and permissions exist and are enforced.
- Admin panel requires `admin.access`; unauthorized/unauthenticated blocked.
- Password hashes never exposed.
- Token-scope foundation and MFA-ready contracts in place.
- No customer accounts or storefront auth endpoints.
