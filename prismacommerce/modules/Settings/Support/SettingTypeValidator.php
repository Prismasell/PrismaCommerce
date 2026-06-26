<?php

namespace Modules\Settings\Support;

/**
 * Validates and casts setting values for the supported foundation types.
 * Extend KNOWN_TYPES (and the match arms) as later modules add types.
 */
class SettingTypeValidator
{
    public const KNOWN_TYPES = [
        'string',
        'boolean',
        'integer',
        'float',
        'array',
        'currency',
        'integer_minor_unit',
    ];

    /**
     * ISO 4217 currency codes accepted by the `currency` type. A curated subset
     * is sufficient for the foundation; extend as needed.
     *
     * @var array<int, string>
     */
    public const CURRENCY_CODES = [
        'USD', 'EUR', 'GBP', 'JPY', 'CNY', 'AUD', 'CAD', 'CHF', 'HKD', 'SGD',
        'INR', 'AED', 'SAR', 'PKR', 'BDT', 'MYR', 'IDR', 'THB', 'ZAR', 'BRL',
        'MXN', 'NZD', 'SEK', 'NOK', 'DKK', 'PLN', 'TRY', 'RUB', 'KRW', 'NGN',
    ];

    public static function isKnownType(string $type): bool
    {
        return in_array($type, self::KNOWN_TYPES, true);
    }

    public static function validate(string $type, mixed $value): bool
    {
        return match ($type) {
            'string' => is_string($value),
            'boolean' => is_bool($value) || in_array($value, [0, 1, '0', '1', 'true', 'false'], true),
            'integer' => is_int($value) || (is_string($value) && preg_match('/^-?\d+$/', $value) === 1),
            'float' => is_int($value) || is_float($value) || (is_string($value) && is_numeric($value)),
            'array' => is_array($value),
            'currency' => is_string($value) && in_array(strtoupper($value), self::CURRENCY_CODES, true),
            'integer_minor_unit' => self::isNonNegativeInteger($value),
            default => false,
        };
    }

    public static function cast(string $type, mixed $value): mixed
    {
        return match ($type) {
            'string' => (string) $value,
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer', 'integer_minor_unit' => (int) $value,
            'float' => (float) $value,
            'array' => (array) $value,
            'currency' => strtoupper((string) $value),
            default => $value,
        };
    }

    private static function isNonNegativeInteger(mixed $value): bool
    {
        if (is_int($value)) {
            return $value >= 0;
        }

        return is_string($value) && preg_match('/^\d+$/', $value) === 1;
    }
}
