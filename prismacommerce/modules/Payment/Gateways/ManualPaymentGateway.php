<?php

namespace Modules\Payment\Gateways;

use Modules\Commerce\Contracts\PaymentGatewayContract;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\PaymentResult;
use Modules\Commerce\Support\PublicId;
use Modules\Payment\Enums\PaymentStatus;
use Modules\Payment\Services\PaymentStatusNormalizer;

/**
 * Built-in manual/offline payment gateway (bank transfer, cash on delivery,
 * pay-on-invoice). Payments start pending and are confirmed out-of-band; this is
 * the default gateway so the platform always has a working, provider-free option
 * and a reference implementation of PaymentGatewayContract.
 */
class ManualPaymentGateway implements PaymentGatewayContract
{
    public const CODE = 'manual';

    public function __construct(
        private readonly PaymentStatusNormalizer $normalizer,
    ) {}

    public function authorize(Money $amount, array $context): PaymentResult
    {
        // No provider to authorize against — the amount awaits manual confirmation.
        return $this->result(PaymentStatus::RequiresAction, $amount, false);
    }

    public function capture(string $reference, ?Money $amount = null): PaymentResult
    {
        return $this->result(PaymentStatus::Paid, $amount ?? Money::zero('USD'), true, $reference);
    }

    public function purchase(Money $amount, array $context): PaymentResult
    {
        // Recorded as pending; an admin marks it paid when funds are received.
        return $this->result(PaymentStatus::Pending, $amount, false);
    }

    public function void(string $reference): PaymentResult
    {
        return $this->result(PaymentStatus::Cancelled, Money::zero('USD'), false, $reference);
    }

    public function refund(string $reference, Money $amount): PaymentResult
    {
        return $this->result(PaymentStatus::Refunded, $amount, true, $reference);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function verifyCallback(array $payload): array
    {
        $status = $this->normalizer->normalize((string) ($payload['status'] ?? 'pending'));

        return [
            'gateway' => self::CODE,
            'status' => $status->value,
            'reference' => $payload['reference'] ?? null,
            'verified' => true,
            'raw' => $payload,
        ];
    }

    private function result(PaymentStatus $status, Money $amount, bool $successful, ?string $reference = null): PaymentResult
    {
        return new PaymentResult(
            status: $status->value,
            successful: $successful,
            amount: $amount,
            reference: $reference ?? (string) PublicId::generate('pay'),
            raw: ['gateway' => self::CODE],
        );
    }
}
