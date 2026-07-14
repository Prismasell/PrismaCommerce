<?php

namespace Modules\Payment\Tests\Feature;

use Modules\Commerce\Contracts\ExtensionRegistryContract;
use Modules\Commerce\Contracts\PaymentGatewayContract;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\PaymentResult;
use Modules\Payment\Enums\PaymentStatus;
use Modules\Payment\Exceptions\UnknownPaymentGatewayException;
use Modules\Payment\Gateways\ManualPaymentGateway;
use Modules\Payment\Services\PaymentGatewayRegistry;
use Tests\TestCase;

class PaymentGatewayRegistryTest extends TestCase
{
    public function test_the_manual_gateway_is_registered_as_the_default(): void
    {
        $registry = app(PaymentGatewayRegistry::class);

        $this->assertSame('manual', $registry->defaultCode());
        $this->assertInstanceOf(ManualPaymentGateway::class, $registry->default());
        $this->assertInstanceOf(ManualPaymentGateway::class, app(PaymentGatewayContract::class));
        $this->assertContains('manual', $registry->codes());
    }

    public function test_a_plugin_can_register_a_gateway_by_code(): void
    {
        $registry = app(PaymentGatewayRegistry::class);
        $registry->register('fake', $this->fakeGateway());

        $this->assertTrue($registry->has('fake'));
        $this->assertSame('paid', $registry->get('fake')->purchase(Money::of(100, 'USD'), [])->status);
        // Registering non-default does not steal the default slot.
        $this->assertSame('manual', $registry->defaultCode());
    }

    public function test_registration_is_recorded_in_the_shared_extension_point(): void
    {
        app(PaymentGatewayRegistry::class); // triggers boot registration

        $this->assertContains('manual', app(ExtensionRegistryContract::class)->for('payment.gateways'));
    }

    public function test_unknown_gateway_throws(): void
    {
        $this->expectException(UnknownPaymentGatewayException::class);
        app(PaymentGatewayRegistry::class)->get('nope');
    }

    private function fakeGateway(): PaymentGatewayContract
    {
        return new class implements PaymentGatewayContract
        {
            public function authorize(Money $amount, array $context): PaymentResult
            {
                return new PaymentResult(PaymentStatus::Authorized->value, false, $amount);
            }

            public function capture(string $reference, ?Money $amount = null): PaymentResult
            {
                return new PaymentResult(PaymentStatus::Paid->value, true, $amount ?? Money::zero('USD'), $reference);
            }

            public function purchase(Money $amount, array $context): PaymentResult
            {
                return new PaymentResult(PaymentStatus::Paid->value, true, $amount);
            }

            public function void(string $reference): PaymentResult
            {
                return new PaymentResult(PaymentStatus::Cancelled->value, false, Money::zero('USD'), $reference);
            }

            public function refund(string $reference, Money $amount): PaymentResult
            {
                return new PaymentResult(PaymentStatus::Refunded->value, true, $amount, $reference);
            }

            public function verifyCallback(array $payload): array
            {
                return ['verified' => true];
            }
        };
    }
}
