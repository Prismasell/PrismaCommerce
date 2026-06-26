<?php

namespace Modules\User\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminAccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create()->assignRole($role);
    }

    public function test_guest_is_redirected_from_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect();
    }

    public function test_super_admin_can_access_admin_panel(): void
    {
        $this->actingAs($this->userWithRole('Super Admin'))
            ->get('/admin')
            ->assertSuccessful();
    }

    public function test_user_without_admin_access_permission_is_forbidden(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_role_with_admin_access_can_reach_the_panel(): void
    {
        $limited = Role::findOrCreate('Limited', 'web');
        $limited->givePermissionTo(Permission::findByName('admin.access'));

        $this->actingAs($this->userWithRole('Limited'))
            ->get('/admin')
            ->assertSuccessful();
    }

    public function test_access_control_resource_pages_render_for_super_admin(): void
    {
        $admin = $this->userWithRole('Super Admin');

        $this->actingAs($admin)->get('/admin/users')->assertSuccessful();
        $this->actingAs($admin)->get('/admin/roles')->assertSuccessful();
        $this->actingAs($admin)->get('/admin/permissions')->assertSuccessful();
    }

    public function test_user_resource_is_gated_by_users_view_permission(): void
    {
        $limited = Role::findOrCreate('Limited', 'web');
        $limited->givePermissionTo(Permission::findByName('admin.access'));

        $limitedUser = $this->userWithRole('Limited');
        $admin = $this->userWithRole('Super Admin');

        // Limited user can reach the panel but cannot view users.
        $this->assertFalse(Gate::forUser($limitedUser)->allows('viewAny', User::class));
        // Super Admin bypasses every check.
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
    }
}
