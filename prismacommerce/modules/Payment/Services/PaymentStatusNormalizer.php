<?php

namespace Modules\Payment\Services;

use Modules\Payment\Enums\PaymentStatus;

/**
 * Maps a provider's raw status string onto a normalized PaymentStatus. Gateways
 * supply their own provider-specific map; unrecognized statuses fall back to a
 * safe default (pending) rather than guessing success. The raw status is kept by
 * the caller as metadata.
 */
class PaymentStatusNormalizer
{
    /**
     * @param  array<string, PaymentStatus>  $map  Provider raw status => normalized status.
     */
    public function normalize(string $rawStatus, array $map = [], PaymentStatus $default = PaymentStatus::Pending): PaymentStatus
    {
        $key = strtolower(trim($rawStatus));

        return $map[$key] ?? PaymentStatus::tryFrom($key) ?? $default;
    }
}
