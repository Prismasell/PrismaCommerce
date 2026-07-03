<?php

namespace Modules\Variant\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Permission\Database\Seeders\RolesAndPermissionsSeeder;
use Modules\Product\Models\Product;
use Modules\Variant\Models\Attribute;
use Modules\Variant\Models\ProductVariant;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class VariantAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_attribute_and_variant_pages_visible_to_authorized_admin(): void
    {
        Attribute::query()->create(['name' => 'Color', 'slug' => 'color']);
        $product = Product::query()->create(['name' => 'Tee', 'slug' => 'tee', 'status' => 'active']);
        ProductVariant::query()->create(['product_id' => $product->id, 'sku' => 'tee-1']);

        $admin = User::factory()->create()->assignRole('Super Admin');

        $this->actingAs($admin)->get('/admin/attributes')->assertSuccessful()->assertSee('Color');
        $this->actingAs($admin)->get('/admin/variants')->assertSuccessful()->assertSee('TEE-1');
    }

    public function test_pages_forbidden_without_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/attributes')->assertForbidden();
        $this->actingAs($user)->get('/admin/variants')->assertForbidden();
    }

    public function test_variant_permissions_are_aggregated_from_the_manifest(): void
    {
        foreach (['attributes.view', 'attributes.manage', 'variants.view', 'variants.manage'] as $permission) {
            $this->assertTrue(Permission::where('name', $permission)->exists());
        }
    }
}
