<?php

namespace Modules\Permission\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolesAndPermissionsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_admin_roles_and_permissions(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        // At least the central-config permissions exist (modules may contribute
        // more via their manifests).
        $this->assertGreaterThanOrEqual(10, Permission::count());
        foreach (['admin.access', 'users.view', 'roles.view', 'permissions.view'] as $permission) {
            $this->assertTrue(Permission::where('name', $permission)->exists(), "Missing permission [{$permission}]");
        }

        foreach (['Super Admin', 'Administrator', 'Store Manager', 'Content Manager', 'Support Agent'] as $role) {
            $this->assertTrue(Role::where('name', $role)->exists(), "Missing role [{$role}]");
        }
    }

    public function test_super_admin_role_receives_every_permission(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $superAdmin = Role::findByName('Super Admin');

        $this->assertSame(Permission::count(), $superAdmin->permissions()->count());
    }

    public function test_limited_role_receives_only_its_granted_permissions(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $storeManager = Role::findByName('Store Manager');

        $this->assertSame(['admin.access'], $storeManager->permissions->pluck('name')->all());
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $countAfterFirst = Permission::count();

        $this->seed(RolesAndPermissionsSeeder::class);

        // Re-running must not duplicate permissions or roles.
        $this->assertSame($countAfterFirst, Permission::count());
        $this->assertSame(5, Role::count());
    }
}
