<?php

namespace Modules\Store\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Modules\Store\Database\Seeders\DefaultStoreSeeder;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class StoreAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(DefaultStoreSeeder::class);
    }

    public function test_stores_page_is_visible_to_authorized_admin(): void
    {
        $admin = User::factory()->create()->assignRole('Super Admin');

        $this->actingAs($admin)
            ->get('/admin/stores')
            ->assertSuccessful()
            ->assertSee('Prisma Commerce');
    }

    public function test_stores_page_is_forbidden_without_permission(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/stores')
            ->assertForbidden();
    }

    public function test_store_permissions_are_aggregated_from_the_manifest(): void
    {
        foreach (['stores.view', 'stores.manage'] as $permission) {
            $this->assertTrue(Permission::where('name', $permission)->exists());
        }
    }
}
