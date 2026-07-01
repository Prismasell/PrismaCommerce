<?php

namespace Modules\Pricing\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Pricing\Services\PriceResolver;
use Tests\TestCase;

class PriceResolverTest extends TestCase
{
    use RefreshDatabase;

    private function createPrice(array $attributes): Price
    {
        $this->seed(DefaultPriceListSeeder::class);
        $list = PriceList::query()->default()->first();

        return Price::query()->create(array_merge([
            'price_list_id' => $list->id,
            'priceable_type' => 'variant',
            'priceable_id' => 'var_1',
            'currency' => 'USD',
            'amount_minor' => 2000,
        ], $attributes));
    }

    private function resolver(): PriceResolver
    {
        return app(PriceResolver::class);
    }

    public function test_base_price_with_compare_at(): void
    {
        $this->createPrice(['compare_at_minor' => 2500]);

        $result = $this->resolver()->resolve('variant', 'var_1');

        $this->assertSame(2000, $result->base->minorUnits);
        $this->assertSame(2000, $result->final->minorUnits);
        $this->assertSame(2500, $result->compareAt->minorUnits);
        $this->assertFalse($result->onSale());
    }

    public function test_active_sale_within_window_is_applied(): void
    {
        $this->createPrice([
            'sale_minor' => 1500,
            'sale_starts_at' => Carbon::now()->subDay(),
            'sale_ends_at' => Carbon::now()->addDay(),
        ]);

        $result = $this->resolver()->resolve('variant', 'var_1');

        $this->assertSame(1500, $result->final->minorUnits);
        $this->assertTrue($result->onSale());
    }

    public function test_sale_outside_window_is_ignored(): void
    {
        $this->createPrice([
            'sale_minor' => 1500,
            'sale_starts_at' => Carbon::now()->addDay(),
            'sale_ends_at' => Carbon::now()->addDays(2),
        ]);

        $result = $this->resolver()->resolve('variant', 'var_1');

        $this->assertSame(2000, $result->final->minorUnits);
        $this->assertFalse($result->onSale());
    }

    public function test_unknown_priceable_returns_null(): void
    {
        $this->seed(DefaultPriceListSeeder::class);

        $this->assertNull($this->resolver()->resolve('variant', 'missing'));
    }
}
