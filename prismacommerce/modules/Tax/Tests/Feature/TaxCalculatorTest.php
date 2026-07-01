<?php

namespace Modules\Tax\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\TaxProviderContract;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Tax\Models\TaxRate;
use Modules\Tax\Models\TaxZone;
use Modules\Tax\Services\TaxCalculator;
use Tests\TestCase;

class TaxCalculatorTest extends TestCase
{
    use RefreshDatabase;

    private function zoneWithRate(array $rate = []): void
    {
        $zone = TaxZone::query()->create(['name' => 'US', 'country_code' => 'US']);
        TaxRate::query()->create(array_merge([
            'tax_zone_id' => $zone->id,
            'tax_class' => 'standard',
            'name' => 'Sales Tax',
            'rate' => 0.17,
            'inclusive' => false,
        ], $rate));
    }

    private function us(): Address
    {
        return new Address('1 St', 'City', 'US');
    }

    public function test_contract_is_bound_to_the_calculator(): void
    {
        $this->assertInstanceOf(TaxCalculator::class, app(TaxProviderContract::class));
    }

    public function test_exclusive_line_tax(): void
    {
        $this->zoneWithRate();

        $tax = app(TaxProviderContract::class)->lineTax(Money::of(1000, 'USD'), 'standard', $this->us());

        $this->assertSame(170, $tax->amount->minorUnits);
        $this->assertSame(0.17, $tax->rate);
        $this->assertFalse($tax->inclusive);
    }

    public function test_inclusive_line_tax_extracts_tax_from_gross(): void
    {
        $this->zoneWithRate(['inclusive' => true]);

        // 1170 gross at 17% inclusive → 170 tax (net 1000).
        $tax = app(TaxProviderContract::class)->lineTax(Money::of(1170, 'USD'), 'standard', $this->us());

        $this->assertSame(170, $tax->amount->minorUnits);
        $this->assertTrue($tax->inclusive);
    }

    public function test_zero_tax_when_no_zone_matches(): void
    {
        $tax = app(TaxProviderContract::class)->lineTax(Money::of(1000, 'USD'), 'standard', new Address('1', 'C', 'FR'));

        $this->assertSame(0, $tax->amount->minorUnits);
        $this->assertSame(0.0, $tax->rate);
    }

    public function test_cart_and_shipping_tax(): void
    {
        $this->zoneWithRate();
        $provider = app(TaxProviderContract::class);

        $cart = $provider->cartTax([
            ['taxable_minor' => 1000, 'currency' => 'USD', 'tax_class' => 'standard'],
            ['taxable_minor' => 2000, 'currency' => 'USD', 'tax_class' => 'standard'],
        ], $this->us());

        $this->assertCount(2, $cart);
        $this->assertSame(170, $cart[0]->amount->minorUnits);
        $this->assertSame(340, $cart[1]->amount->minorUnits);
        $this->assertSame(85, $provider->shippingTax(Money::of(500, 'USD'), $this->us())->amount->minorUnits);
    }
}
