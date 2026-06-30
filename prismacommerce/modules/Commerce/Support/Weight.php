<?php

namespace Modules\Commerce\Support;

use InvalidArgumentException;

/**
 * Immutable weight value object (value + unit). Used by shipping and product
 * contracts. Conversion logic is intentionally deferred to shipping modules.
 */
final readonly class Weight
{
    public const UNITS = ['g', 'kg', 'oz', 'lb'];

    public function __construct(
        public float $value,
        public string $unit = 'g',
    ) {
        if ($value < 0) {
            throw new InvalidArgumentException('Weight cannot be negative.');
        }

        if (! in_array($unit, self::UNITS, true)) {
            throw new InvalidArgumentException("Invalid weight unit [{$unit}].");
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['value' => $this->value, 'unit' => $this->unit];
    }
}
