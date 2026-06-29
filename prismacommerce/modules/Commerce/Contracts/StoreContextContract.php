<?php

namespace Modules\Commerce\Contracts;

/**
 * Describes the current store scope for commerce operations. The kernel ships a
 * single-store placeholder; the real, multi-store-aware implementation arrives
 * with the Store Foundation (M1B-04).
 */
interface StoreContextContract
{
    /**
     * The current store's public id, or null when no store is resolved yet.
     */
    public function storeId(): ?string;

    /**
     * The active currency (ISO 4217) for the current store scope.
     */
    public function currency(): string;

    /**
     * The active locale for the current store scope.
     */
    public function locale(): string;
}
