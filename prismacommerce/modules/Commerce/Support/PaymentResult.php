<?php

namespace Modules\Commerce\Support;

/**
 * Normalized result of a payment gateway operation. Gateways map their
 * provider-specific responses onto this shape so the platform never depends on
 * a particular provider's status vocabulary.
 */
final readonly class PaymentResult
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public string $status,
        public bool $successful,
        public Money $amount,
        public ?string $reference = null,
        public array $raw = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'successful' => $this->successful,
            'amount_minor' => $this->amount->minorUnits,
            'currency' => $this->amount->currency,
            'reference' => $this->reference,
        ];
    }
}
