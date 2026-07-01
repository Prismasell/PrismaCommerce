<?php

namespace Modules\Product\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Modules\Product\Enums\ProductStatus;
use Modules\Product\Enums\ProductType;
use Modules\Product\Models\Product;
use Tests\TestCase;

class ProductModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_tables_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('products', ['public_id', 'store_id', 'slug', 'type', 'status', 'description']));
        $this->assertTrue(Schema::hasColumns('product_media', ['public_id', 'product_id', 'path', 'alt', 'position', 'is_primary']));
    }

    public function test_product_casts_enums_and_has_public_id_and_media(): void
    {
        $product = Product::query()->create([
            'name' => 'Widget',
            'slug' => 'widget',
            'type' => ProductType::Simple->value,
            'status' => ProductStatus::Active->value,
        ]);

        $product->media()->create(['path' => 'images/widget.jpg', 'alt' => 'Widget', 'is_primary' => true]);

        $this->assertStringStartsWith('prod_', $product->public_id);
        $this->assertSame(ProductStatus::Active, $product->status);
        $this->assertSame(ProductType::Simple, $product->type);
        $this->assertTrue($product->status->isVisible());
        $this->assertStringStartsWith('pmedia_', $product->media->first()->public_id);
    }

    public function test_active_scope_filters_by_status(): void
    {
        Product::query()->create(['name' => 'A', 'slug' => 'a', 'status' => 'active']);
        Product::query()->create(['name' => 'B', 'slug' => 'b', 'status' => 'draft']);

        $this->assertSame(1, Product::query()->active()->count());
    }
}
