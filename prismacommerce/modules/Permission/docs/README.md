# Permission Module Foundation

## Goal

M1A-06 introduces `modules/Permission` as the admin authorization foundation for
Prisma Commerce, built on `spatie/laravel-permission`. It owns the canonical
admin roles and permissions and the Super Admin bypass.

It is **admin-only**: no customer or storefront roles/accounts are defined here.

## Architecture

The Permission module belongs to the Core Layer and depends on `core`. It loads
before the `user` module (which depends on `permission`) so roles and
permissions are available when user management boots.

Responsibilities:

- Canonical permission and role definitions (`Config/permissions.php`).
- Idempotent seeding into spatie/laravel-permission.
- `Super Admin` bypass via `Gate::before`.

Source of truth: `config/prisma-permission` (merged from the module config).
Later modules extend the permission list with their own domains.

## Roles & Permissions

Default roles: Super Admin, Administrator, Store Manager, Content Manager,
Support Agent. Guard: `web`.

Foundation permissions: `admin.access`, `users.*`, `roles.*`, `permissions.view`.

`Super Admin` is granted every permission and additionally bypasses all checks
through `Gate::before`.

## Database Schema

No new migrations. The spatie permission tables are provided by the
`create_permission_tables` migration from M1A-02 baseline.

## Seeding

```
php artisan db:seed --class="Modules\\Permission\\Database\\Seeders\\RolesAndPermissionsSeeder"
```

The seeder is idempotent and safe to re-run; it syncs role permissions to match
the config.

## APIs

No API endpoints are introduced. Authorization integrates through Laravel gates
and policies.

## Admin UI

The Filament Role and Permission management resources are added in the same
milestone (see the User module slice and panel wiring).

## Tests

- Manifest validates for registry discovery and depends on `core`.
- Seeder creates the expected roles and permissions and is idempotent.
- Super Admin receives every permission; limited roles receive only their grants.

## Acceptance Criteria

- Admin roles and permissions seed deterministically.
- Super Admin bypasses permission checks.
- No customer/storefront roles or accounts are defined.
- No commerce permissions are seeded in the foundation.
