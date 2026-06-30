<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\PaymentResult;

/**
 * Payment gateway operations, normalized across providers. Implemented by
 * payment plugins (M1B-14+); plugins register gateways without editing core.
 */
interface PaymentGatewayContract
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function authorize(Money $amount, array $context): PaymentResult;

    public function capture(string $reference, ?Money $amount = null): PaymentResult;

    /**
     * @param  array<string, mixed>  $context
     */
    public function purchase(Money $amount, array $context): PaymentResult;

    public function void(string $reference): PaymentResult;

    public function refund(string $reference, Money $amount): PaymentResult;

    /**
     * Verify and normalize an asynchronous provider callback/webhook.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function verifyCallback(array $payload): array;
}
