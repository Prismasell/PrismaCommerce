<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\NotificationChannelContract;
use Modules\Commerce\Contracts\PaymentGatewayContract;
use Modules\Commerce\Contracts\SearchIndexContract;
use Modules\Commerce\Contracts\ShippingProviderContract;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\Notification;
use Modules\Commerce\Support\PaymentResult;
use Modules\Commerce\Support\SearchDocument;
use Modules\Commerce\Support\ShippingQuote;
use Modules\Notification\Services\NotificationChannelRegistry;
use Modules\Payment\Services\PaymentGatewayRegistry;
use Modules\Shipping\Services\ShippingProviderRegistry;
use Tests\TestCase;

/**
 * M1B-20 regression: the extension points accept plugin registrations and
 * re-bindings without any core edits — payment gateways, shipping providers,
 * notification channels, and the search engine.
 */
class PluginExtensionRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_plugin_can_register_a_payment_gateway(): void
    {
        app(PaymentGatewayRegistry::class)->register('acme_pay', new class implements PaymentGatewayContract
        {
            public function authorize(Money $a, array $c): PaymentResult
            {
                return new PaymentResult('authorized', false, $a);
            }

            public function capture(string $r, ?Money $a = null): PaymentResult
            {
                return new PaymentResult('paid', true, $a ?? Money::zero('USD'), $r);
            }

            public function purchase(Money $a, array $c): PaymentResult
            {
                return new PaymentResult('paid', true, $a);
            }

            public function void(string $r): PaymentResult
            {
                return new PaymentResult('cancelled', false, Money::zero('USD'), $r);
            }

            public function refund(string $r, Money $a): PaymentResult
            {
                return new PaymentResult('refunded', true, $a, $r);
            }

            public function verifyCallback(array $p): array
            {
                return ['verified' => true];
            }
        });

        $result = app(PaymentGatewayRegistry::class)->get('acme_pay')->purchase(Money::of(100, 'USD'), []);
        $this->assertTrue($result->successful);
    }

    public function test_a_plugin_can_register_a_shipping_provider(): void
    {
        app(ShippingProviderRegistry::class)->register('acme_ship', new class implements ShippingProviderContract
        {
            public function quote(Address $d, array $p): array
            {
                return [new ShippingQuote('overnight', 'Overnight', Money::of(2500, 'USD'))];
            }

            public function createShipment(string $o, string $s): string
            {
                return 'shp_acme123456';
            }

            public function track(string $s): array
            {
                return ['status' => 'in_transit'];
            }
        });

        $quotes = app(ShippingProviderRegistry::class)->get('acme_ship')
            ->quote(new Address(line1: '1 Main St', city: 'NYC', countryCode: 'US'), []);
        $this->assertSame('overnight', $quotes[0]->service);
    }

    public function test_a_plugin_can_register_a_notification_channel(): void
    {
        app(NotificationChannelRegistry::class)->register('acme_sms', new class implements NotificationChannelContract
        {
            public function key(): string
            {
                return 'acme_sms';
            }

            public function send(Notification $n): void {}
        });

        $this->assertSame('acme_sms', app(NotificationChannelRegistry::class)->get('acme_sms')->key());
    }

    public function test_a_plugin_can_replace_the_search_engine(): void
    {
        // Re-bind the kernel contract, as an engine plugin would.
        app()->instance(SearchIndexContract::class, new class implements SearchIndexContract
        {
            public function index(SearchDocument $d): void {}

            public function remove(string $i, string $id): void {}

            public function flush(string $i): void {}

            public function search(string $i, string $q, array $f = []): array
            {
                return [['id' => 'from_plugin_engine']];
            }
        });

        $this->assertSame('from_plugin_engine', app(SearchIndexContract::class)->search('products', 'x')[0]['id']);
    }
}
