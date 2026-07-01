<?php

namespace Modules\Variant\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Modules\Product\Models\Product;
use Modules\Variant\Models\Attribute;
use Modules\Variant\Models\ProductVariant;
use Tests\TestCase;

class VariantModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_tables_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('attributes', ['public_id', 'slug']));
        $this->assertTrue(Schema::hasColumns('attribute_options', ['public_id', 'attribute_id', 'value']));
        $this->assertTrue(Schema::hasColumns('product_variants', ['public_id', 'product_id', 'sku', 'is_default']));
        $this->assertTrue(Schema::hasColumns('variant_option', ['product_variant_id', 'attribute_option_id']));
    }

    public function test_attribute_has_options(): void
    {
        $attr = Attribute::query()->create(['name' => 'Color', 'slug' => 'color']);
        $red = $attr->options()->create(['value' => 'red', 'label' => 'Red']);

        $this->assertStringStartsWith('attr_', $attr->public_id);
        $this->assertStringStartsWith('attropt_', $red->public_id);
        $this->assertTrue($attr->options->contains($red));
    }

    public function test_variant_has_sku_and_options(): void
    {
        $product = Product::query()->create(['name' => 'Tee', 'slug' => 'tee', 'status' => 'active']);
        $attr = Attribute::query()->create(['name' => 'Color', 'slug' => 'color']);
        $red = $attr->options()->create(['value' => 'red']);

        $variant = ProductVariant::query()->create([
            'product_id' => $product->id,
            'sku' => 'tee-red',
            'is_default' => true,
        ]);
        $variant->options()->attach($red);

        $this->assertStringStartsWith('var_', $variant->public_id);
        $this->assertSame('TEE-RED', $variant->sku);   // normalized by the Sku value object
        $this->assertTrue($variant->options->contains($red));
    }
}
