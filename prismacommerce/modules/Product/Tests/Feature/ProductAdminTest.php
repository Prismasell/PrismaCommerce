<?php

namespace Modules\Product\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Modules\Product\Models\Product;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ProductAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_products_page_is_visible_to_authorized_admin(): void
    {
        Product::query()->create(['name' => 'Gizmo', 'slug' => 'gizmo', 'status' => 'active']);
        $admin = User::factory()->create()->assignRole('Super Admin');

        $this->actingAs($admin)
            ->get('/admin/products')
            ->assertSuccessful()
            ->assertSee('Gizmo');
    }

    public function test_products_page_is_forbidden_without_permission(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/products')
            ->assertForbidden();
    }

    public function test_product_permissions_are_aggregated_from_the_manifest(): void
    {
        foreach (['products.view', 'products.create', 'products.edit', 'products.delete'] as $permission) {
            $this->assertTrue(Permission::where('name', $permission)->exists());
        }
    }
}
