<?php

namespace Modules\Commerce\Support;

/**
 * A single shipping rate option returned by a shipping provider.
 */
final readonly class ShippingQuote
{
    public function __construct(
        public string $service,
        public string $label,
        public Money $rate,
        public ?string $estimatedDelivery = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'service' => $this->service,
            'label' => $this->label,
            'rate_minor' => $this->rate->minorUnits,
            'currency' => $this->rate->currency,
            'estimated_delivery' => $this->estimatedDelivery,
        ];
    }
}
