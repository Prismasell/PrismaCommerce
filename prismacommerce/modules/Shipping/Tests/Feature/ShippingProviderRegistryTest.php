<?php

namespace Modules\Shipping\Tests\Feature;

use Modules\Commerce\Contracts\ExtensionRegistryContract;
use Modules\Commerce\Contracts\ShippingProviderContract;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\ShippingQuote;
use Modules\Shipping\Exceptions\UnknownShippingProviderException;
use Modules\Shipping\Providers\FlatRateShippingProvider;
use Modules\Shipping\Services\ShippingProviderRegistry;
use Tests\TestCase;

class ShippingProviderRegistryTest extends TestCase
{
    public function test_the_flat_rate_provider_is_registered_as_the_default(): void
    {
        $registry = app(ShippingProviderRegistry::class);

        $this->assertSame('flat_rate', $registry->defaultCode());
        $this->assertInstanceOf(FlatRateShippingProvider::class, $registry->default());
        $this->assertInstanceOf(FlatRateShippingProvider::class, app(ShippingProviderContract::class));
        $this->assertContains('flat_rate', $registry->codes());
    }

    public function test_a_plugin_can_register_a_provider_and_it_is_recorded_in_the_extension_point(): void
    {
        $registry = app(ShippingProviderRegistry::class);
        $registry->register('fake', $this->fakeProvider());

        $this->assertTrue($registry->has('fake'));
        $this->assertSame('flat_rate', $registry->defaultCode());
        $this->assertContains('flat_rate', app(ExtensionRegistryContract::class)->for('shipping.providers'));
    }

    public function test_unknown_provider_throws(): void
    {
        $this->expectException(UnknownShippingProviderException::class);
        app(ShippingProviderRegistry::class)->get('nope');
    }

    private function fakeProvider(): ShippingProviderContract
    {
        return new class implements ShippingProviderContract
        {
            public function quote(Address $destination, array $parcel): array
            {
                return [new ShippingQuote('express', 'Express', Money::of(1500, 'USD'))];
            }

            public function createShipment(string $orderId, string $service): string
            {
                return 'shp_fake123456';
            }

            public function track(string $shipmentId): array
            {
                return ['status' => 'in_transit'];
            }
        };
    }
}
