<?php

namespace Modules\Commerce\Support;

use InvalidArgumentException;

/**
 * Immutable postal address value object shared across commerce (carts, orders,
 * shipping, tax). Stored as a snapshot on historical records so it never changes
 * after an order exists.
 */
final readonly class Address
{
    public function __construct(
        public string $line1,
        public string $city,
        public string $countryCode,
        public ?string $line2 = null,
        public ?string $region = null,
        public ?string $postalCode = null,
        public ?string $name = null,
        public ?string $company = null,
        public ?string $phone = null,
    ) {
        if (trim($line1) === '' || trim($city) === '') {
            throw new InvalidArgumentException('Address requires at least line1 and city.');
        }

        if (! preg_match('/^[A-Z]{2}$/', $countryCode)) {
            throw new InvalidArgumentException("Invalid ISO 3166-1 alpha-2 country code [{$countryCode}].");
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            line1: (string) ($data['line1'] ?? ''),
            city: (string) ($data['city'] ?? ''),
            countryCode: strtoupper((string) ($data['country_code'] ?? '')),
            line2: isset($data['line2']) ? (string) $data['line2'] : null,
            region: isset($data['region']) ? (string) $data['region'] : null,
            postalCode: isset($data['postal_code']) ? (string) $data['postal_code'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            company: isset($data['company']) ? (string) $data['company'] : null,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'company' => $this->company,
            'line1' => $this->line1,
            'line2' => $this->line2,
            'city' => $this->city,
            'region' => $this->region,
            'postal_code' => $this->postalCode,
            'country_code' => $this->countryCode,
            'phone' => $this->phone,
        ];
    }
}
