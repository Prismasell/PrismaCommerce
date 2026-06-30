<?php

namespace Modules\Commerce\Support;

use InvalidArgumentException;

/**
 * Immutable tax amount value object: the computed tax Money plus the rate, the
 * taxable base, inclusive/exclusive mode, and optional tax class — matching the
 * Database Standards' tax snapshot requirements.
 */
final readonly class TaxAmount
{
    public function __construct(
        public Money $amount,
        public Money $taxableBase,
        public float $rate,
        public bool $inclusive = false,
        public ?string $taxClass = null,
    ) {
        if ($rate < 0) {
            throw new InvalidArgumentException('Tax rate cannot be negative.');
        }

        if ($amount->currency !== $taxableBase->currency) {
            throw new InvalidArgumentException('Tax amount and taxable base must share a currency.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'amount_minor' => $this->amount->minorUnits,
            'currency' => $this->amount->currency,
            'taxable_base_minor' => $this->taxableBase->minorUnits,
            'rate' => $this->rate,
            'inclusive' => $this->inclusive,
            'tax_class' => $this->taxClass,
        ];
    }
}
