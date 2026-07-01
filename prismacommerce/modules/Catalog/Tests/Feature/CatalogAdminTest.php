<?php

namespace Modules\Catalog\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Catalog\Models\Brand;
use Modules\Catalog\Models\Category;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CatalogAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_category_and_brand_pages_visible_to_authorized_admin(): void
    {
        Category::query()->create(['name' => 'Apparel', 'slug' => 'apparel']);
        Brand::query()->create(['name' => 'Acme', 'slug' => 'acme']);
        $admin = User::factory()->create()->assignRole('Super Admin');

        $this->actingAs($admin)->get('/admin/categories')->assertSuccessful()->assertSee('Apparel');
        $this->actingAs($admin)->get('/admin/brands')->assertSuccessful()->assertSee('Acme');
    }

    public function test_pages_forbidden_without_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/categories')->assertForbidden();
        $this->actingAs($user)->get('/admin/brands')->assertForbidden();
    }

    public function test_catalog_permissions_are_aggregated_from_the_manifest(): void
    {
        foreach (['categories.view', 'categories.manage', 'brands.view', 'brands.manage'] as $permission) {
            $this->assertTrue(Permission::where('name', $permission)->exists());
        }
    }
}
