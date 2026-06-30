<?php

namespace Modules\Commerce\Support;

use InvalidArgumentException;

/**
 * Immutable package dimensions (length x width x height + unit). Used by shipping
 * rate and product contracts.
 */
final readonly class Dimensions
{
    public const UNITS = ['mm', 'cm', 'm', 'in'];

    public function __construct(
        public float $length,
        public float $width,
        public float $height,
        public string $unit = 'cm',
    ) {
        foreach (['length' => $length, 'width' => $width, 'height' => $height] as $name => $value) {
            if ($value < 0) {
                throw new InvalidArgumentException("Dimension [{$name}] cannot be negative.");
            }
        }

        if (! in_array($unit, self::UNITS, true)) {
            throw new InvalidArgumentException("Invalid dimension unit [{$unit}].");
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'length' => $this->length,
            'width' => $this->width,
            'height' => $this->height,
            'unit' => $this->unit,
        ];
    }
}
