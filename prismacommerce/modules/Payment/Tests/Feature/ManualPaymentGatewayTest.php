<?php

namespace Modules\Payment\Tests\Feature;

use Modules\Commerce\Support\Money;
use Modules\Payment\Enums\PaymentStatus;
use Modules\Payment\Gateways\ManualPaymentGateway;
use Modules\Payment\Services\PaymentStatusNormalizer;
use Tests\TestCase;

class ManualPaymentGatewayTest extends TestCase
{
    private ManualPaymentGateway $gateway;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gateway = app(ManualPaymentGateway::class);
    }

    public function test_purchase_is_pending_and_capture_is_paid(): void
    {
        $purchase = $this->gateway->purchase(Money::of(2599, 'USD'), []);
        $this->assertSame(PaymentStatus::Pending->value, $purchase->status);
        $this->assertFalse($purchase->successful);
        $this->assertStringStartsWith('pay_', $purchase->reference);
        $this->assertSame('manual', $purchase->raw['gateway']);

        $capture = $this->gateway->capture($purchase->reference, Money::of(2599, 'USD'));
        $this->assertSame(PaymentStatus::Paid->value, $capture->status);
        $this->assertTrue($capture->successful);
    }

    public function test_authorize_void_and_refund_map_to_normalized_states(): void
    {
        $this->assertSame(PaymentStatus::RequiresAction->value, $this->gateway->authorize(Money::of(100, 'USD'), [])->status);
        $this->assertSame(PaymentStatus::Cancelled->value, $this->gateway->void('pay_abc12345')->status);
        $this->assertSame(PaymentStatus::Refunded->value, $this->gateway->refund('pay_abc12345', Money::of(100, 'USD'))->status);
    }

    public function test_verify_callback_normalizes_the_provider_status(): void
    {
        $result = $this->gateway->verifyCallback(['status' => 'PAID', 'reference' => 'pay_abc12345']);

        $this->assertTrue($result['verified']);
        $this->assertSame(PaymentStatus::Paid->value, $result['status']);
        $this->assertSame('pay_abc12345', $result['reference']);
    }

    public function test_normalizer_maps_and_falls_back(): void
    {
        $normalizer = new PaymentStatusNormalizer;

        $this->assertSame(PaymentStatus::Paid, $normalizer->normalize('succeeded', ['succeeded' => PaymentStatus::Paid]));
        $this->assertSame(PaymentStatus::Authorized, $normalizer->normalize('authorized'));
        $this->assertSame(PaymentStatus::Pending, $normalizer->normalize('who-knows'));
    }
}
