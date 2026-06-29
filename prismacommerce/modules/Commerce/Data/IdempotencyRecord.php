<?php

namespace Modules\Commerce\Data;

/**
 * A stored idempotency result, scoped per actor + key (per the Database
 * Standards' idempotency actor/key uniqueness). The kernel defines the shape and
 * store contract; a persistent store is provided by a later milestone.
 */
final readonly class IdempotencyRecord
{
    public function __construct(
        public string $actor,
        public string $key,
        public int $statusCode,
        public string $responseBody,
        public ?string $createdAt = null,
    ) {}

    /**
     * Unique scope key combining actor and idempotency key.
     */
    public function scopeKey(): string
    {
        return $this->actor.':'.$this->key;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'actor' => $this->actor,
            'key' => $this->key,
            'status_code' => $this->statusCode,
            'response_body' => $this->responseBody,
            'created_at' => $this->createdAt,
        ];
    }
}
