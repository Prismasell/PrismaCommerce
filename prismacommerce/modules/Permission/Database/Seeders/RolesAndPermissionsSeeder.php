<?php

namespace Modules\Permission\Database\Seeders;

use App\Prisma\Modules\Contracts\ModuleRegistryContract;
use App\Prisma\Modules\Data\ModuleManifest;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Idempotently seed the admin roles and permissions. Permissions come from
     * the central config plus every enabled module's manifest (module-owned
     * permissions). Safe to run repeatedly.
     */
    public function run(): void
    {
        $guard = config('prisma-permission.guard', 'web');

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $modulePermissions = app(ModuleRegistryContract::class)->all()
            ->flatMap(fn (ModuleManifest $manifest): array => $manifest->permissions);

        $allPermissions = collect(config('prisma-permission.permissions', []))
            ->flatten()
            ->merge($modulePermissions)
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
