<?php

namespace Modules\Commerce\Enums;

/**
 * Rounding strategies for money arithmetic that produces fractional minor units
 * (e.g. multiplying a price by a tax rate). Maps to PHP's round() modes.
 */
enum RoundingMode: string
{
    case HalfUp = 'half_up';
    case HalfDown = 'half_down';
    case HalfEven = 'half_even';
    case HalfOdd = 'half_odd';

    public function phpMode(): int
    {
        return match ($this) {
            self::HalfUp => PHP_ROUND_HALF_UP,
            self::HalfDown => PHP_ROUND_HALF_DOWN,
            self::HalfEven => PHP_ROUND_HALF_EVEN,
            self::HalfOdd => PHP_ROUND_HALF_ODD,
        };
    }
}
