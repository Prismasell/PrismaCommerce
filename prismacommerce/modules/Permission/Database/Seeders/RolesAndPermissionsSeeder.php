<?php

namespace Modules\Permission\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Idempotently seed the admin roles and permissions defined in
     * config/prisma-permission. Safe to run repeatedly.
     */
    public function run(): void
    {
        $guard = config('prisma-permission.guard', 'web');

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $allPermissions = collect(config('prisma-permission.permissions', []))
            ->flatten()
            ->unique()
            ->values();

        foreach ($allPermissions as $permission) {
            Permission::findOrCreate($permission, $guard);
        }

        foreach (config('prisma-permission.roles', []) as $roleName => $grants) {
            $role = Role::findOrCreate($roleName, $guard);

            $permissions = $grants === '*'
                ? $allPermissions->all()
                : (array) $grants;

            $role->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
