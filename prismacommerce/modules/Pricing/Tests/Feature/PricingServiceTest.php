<?php

namespace Modules\Pricing\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\PricingContract;
use Modules\Pricing\Database\Seeders\DefaultPriceListSeeder;
use Modules\Pricing\Exceptions\PriceNotFoundException;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;
use Modules\Pricing\Services\PricingService;
use Tests\TestCase;

class PricingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pricing_contract_is_bound_to_the_pricing_service(): void
    {
        $this->assertInstanceOf(PricingService::class, app(PricingContract::class));
    }

    public function test_it_resolves_a_variant_price(): void
    {
        $this->seed(DefaultPriceListSeeder::class);
        $list = PriceList::query()->default()->first();
        Price::query()->create([
            'price_list_id' => $list->id,
            'priceable_type' => 'variant',
            'priceable_id' => 'var_9',
            'currency' => 'USD',
            'amount_minor' => 3200,
        ]);

        $result = app(PricingContract::class)->resolve('var_9', null, 'USD');

        $this->assertSame(3200, $result->final->minorUnits);
    }

    public function test_it_throws_when_no_price_exists(): void
    {
        $this->seed(DefaultPriceListSeeder::class);

        $this->expectException(PriceNotFoundException::class);
        app(PricingContract::class)->resolve('missing', null, 'USD');
    }
}
