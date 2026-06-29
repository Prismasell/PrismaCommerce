<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Data\IdempotencyRecord;

/**
 * Persists and retrieves idempotency results scoped per actor + key. The kernel
 * ships the contract; a database-backed store is provided by a later milestone
 * (the M1A-08 API middleware remains the cache-backed path until then).
 */
interface IdempotencyStoreContract
{
    public function find(string $actor, string $key): ?IdempotencyRecord;

    public function remember(IdempotencyRecord $record): void;
}
