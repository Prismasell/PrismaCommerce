<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Contracts\DiscountContract;
use Modules\Commerce\Contracts\PaymentGatewayContract;
use Modules\Commerce\Contracts\ShippingProviderContract;
use Modules\Commerce\Contracts\TaxProviderContract;
use Modules\Commerce\Contracts\WebhookPublisherContract;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\PaymentResult;
use Modules\Commerce\Support\ShippingQuote;
use Modules\Commerce\Support\TaxAmount;
use Tests\TestCase;

class ProviderContractsTest extends TestCase
{
    public function test_result_value_objects(): void
    {
        $payment = new PaymentResult('captured', true, Money::of(2500, 'USD'), 'pi_123');
        $quote = new ShippingQuote('standard', 'Standard', Money::of(599, 'USD'), '3-5 days');

        $this->assertTrue($payment->toArray()['successful']);
        $this->assertSame(599, $quote->toArray()['rate_minor']);
    }

    public function test_all_provider_contracts_exist(): void
    {
        foreach ([
            PaymentGatewayContract::class,
            ShippingProviderContract::class,
            TaxProviderContract::class,
            DiscountContract::class,
            WebhookPublisherContract::class,
        ] as $contract) {
            $this->assertTrue(interface_exists($contract), "Missing contract [{$contract}].");
        }
    }

    public function test_representative_contracts_are_implementable(): void
    {
        $tax = new class implements TaxProviderContract
        {
            public function lineTax(Money $taxableAmount, string $taxClass, Address $destination): TaxAmount
            {
                return new TaxAmount($taxableAmount->multiply(0.1), $taxableAmount, 0.1);
            }

            public function cartTax(array $lines, Address $destination): array
            {
                return [];
            }

            public function shippingTax(Money $shippingAmount, Address $destination): TaxAmount
            {
                return new TaxAmount($shippingAmount->multiply(0.1), $shippingAmount, 0.1);
            }
        };

        $publisher = new class implements WebhookPublisherContract
        {
            public array $published = [];

            public function publish(string $event, array $payload): void
            {
                $this->published[] = $event;
            }
        };

        $destination = new Address('1 St', 'City', 'US');
        $this->assertSame(100, $tax->lineTax(Money::of(1000, 'USD'), 'standard', $destination)->amount->minorUnits);

        $publisher->publish('commerce.order.created', ['order_id' => 'ord_1']);
        $this->assertSame(['commerce.order.created'], $publisher->published);
    }
}
