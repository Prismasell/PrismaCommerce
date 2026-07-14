<?php

namespace Modules\Shipping\Tests\Feature;

use Modules\Commerce\Contracts\ShippingProviderContract;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\ShippingQuote;
use Modules\Shipping\Services\ShippingProviderRegistry;
use Modules\Shipping\Services\ShippingRateService;
use Tests\TestCase;

class ShippingRateServiceTest extends TestCase
{
    private Address $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->destination = new Address(line1: '1 Main St', city: 'NYC', countryCode: 'US');
    }

    public function test_flat_rate_provider_returns_the_configured_rate(): void
    {
        config()->set('prisma-shipping.flat_rate.amount_minor', 750);
        config()->set('prisma-shipping.flat_rate.currency', 'USD');

        $quotes = app(ShippingRateService::class)->quotes($this->destination, []);

        $this->assertCount(1, $quotes);
        $this->assertSame('standard', $quotes[0]->service);
        $this->assertSame(750, $quotes[0]->rate->minorUnits);
    }

    public function test_rates_are_aggregated_across_all_registered_providers(): void
    {
        app(ShippingProviderRegistry::class)->register('express', $this->expressProvider());

        $quotes = app(ShippingRateService::class)->quotes($this->destination, []);
        $services = array_map(fn (ShippingQuote $q): string => $q->service, $quotes);

        $this->assertContains('standard', $services);
        $this->assertContains('express', $services);
        $this->assertCount(2, $quotes);
    }

    private function expressProvider(): ShippingProviderContract
    {
        return new class implements ShippingProviderContract
        {
            public function quote(Address $destination, array $parcel): array
            {
                return [new ShippingQuote('express', 'Express', Money::of(1500, 'USD'), '1-2 days')];
            }

            public function createShipment(string $orderId, string $service): string
            {
                return 'shp_express12345';
            }

            public function track(string $shipmentId): array
            {
                return ['status' => 'in_transit'];
            }
        };
    }
}
