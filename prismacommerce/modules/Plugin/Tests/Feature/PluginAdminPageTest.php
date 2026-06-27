<?php

namespace Modules\Plugin\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PluginAdminPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_plugins_page_is_visible_to_authorized_admin(): void
    {
        $admin = User::factory()->create()->assignRole('Super Admin');

        $this->actingAs($admin)
            ->get('/admin/plugins')
            ->assertSuccessful()
            ->assertSee('Hello World');
    }

    public function test_plugins_page_is_forbidden_without_permission(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/plugins')
            ->assertForbidden();
    }

    public function test_plugins_permission_is_aggregated_from_the_module_manifest(): void
    {
        $this->assertTrue(
            Permission::where('name', 'plugins.view')->exists(),
        );
    }
}
