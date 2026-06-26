<?php

/*
|--------------------------------------------------------------------------
| Prisma Commerce — Admin Permissions & Roles Foundation
|--------------------------------------------------------------------------
|
| Canonical definition of the admin (platform) authorization model. This is
| the single source of truth seeded into spatie/laravel-permission. Only
| admin-facing roles and permissions live here — customer/storefront accounts
| are intentionally out of scope for the foundation milestones.
|
*/

return [
    'guard' => 'web',

    // Role that bypasses every permission check via Gate::before.
    'super_admin_role' => 'Super Admin',

    /*
     | Permissions grouped by domain. Later modules (Settings, Catalog, etc.)
     | extend this list with their own permissions; the foundation ships the
     | admin shell and user/role management permissions only.
     */
    'permissions' => [
        'admin' => [
            'admin.access',
        ],
        'users' => [
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
        ],
        'roles' => [
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
        ],
        'permissions' => [
            'permissions.view',
        ],
    ],

    /*
     | Default roles and the permissions granted to each. Super Admin is listed
     | for completeness but also bypasses all checks via Gate::before. Use '*'
     | to grant every defined permission.
     */
    'roles' => [
        'Super Admin' => '*',
        // Administrator receives every registered permission (including those
        // contributed by other modules' manifests), but unlike Super Admin it
        // does not bypass Gate::before.
        'Administrator' => '*',
        'Store Manager' => [
            'admin.access',
        ],
        'Content Manager' => [
            'admin.access',
        ],
        'Support Agent' => [
            'admin.access',
        ],
    ],
];
