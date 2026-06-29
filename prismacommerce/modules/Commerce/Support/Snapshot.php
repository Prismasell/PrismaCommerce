<?php

namespace Modules\Commerce\Support;

/**
 * An immutable, point-in-time capture of data. Per the Database Standards,
 * orders (and similar records) store snapshots so historical documents never
 * recalculate from mutable product/pricing/tax records. Stored as JSON by the
 * owning table; the kernel only provides the value object.
 */
final readonly class Snapshot
{
    /**
     * @param  array<string, mixed>  $data
     */
    private function __construct(
        public array $data,
        public string $capturedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function capture(array $data): self
    {
        return new self($data, now()->toIso8601String());
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            is_array($payload['data'] ?? null) ? $payload['data'] : [],
            isset($payload['captured_at']) && is_string($payload['captured_at'])
                ? $payload['captured_at']
                : now()->toIso8601String(),
        );
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->data, $key, $default);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'data' => $this->data,
            'captured_at' => $this->capturedAt,
        ];
    }
}
