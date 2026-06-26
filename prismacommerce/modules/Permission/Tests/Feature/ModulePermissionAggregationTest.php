<?php

namespace Modules\Permission\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ModulePermissionAggregationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_permissions_declared_in_module_manifests(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        // settings.manage is declared in the Settings module manifest, not the
        // central permission config.
        $this->assertTrue(Permission::where('name', 'settings.manage')->exists());
        $this->assertTrue(Permission::where('name', 'settings.view')->exists());
    }

    public function test_administrator_receives_module_permissions(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $administrator = Role::findByName('Administrator');

        $this->assertTrue($administrator->hasPermissionTo('settings.manage'));
    }
}
