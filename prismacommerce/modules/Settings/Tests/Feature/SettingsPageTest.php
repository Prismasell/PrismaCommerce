<?php

namespace Modules\Settings\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SettingsPageTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/admin/manage-general-settings';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_super_admin_can_open_the_general_settings_page(): void
    {
        $admin = User::factory()->create()->assignRole('Super Admin');

        $this->actingAs($admin)->get(self::URL)->assertSuccessful();
    }

    public function test_user_without_settings_manage_cannot_open_the_page(): void
    {
        $limited = Role::findOrCreate('Limited', 'web');
        $limited->givePermissionTo(Permission::findByName('admin.access'));

        $user = User::factory()->create()->assignRole('Limited');

        $this->actingAs($user)->get(self::URL)->assertForbidden();
    }
}
