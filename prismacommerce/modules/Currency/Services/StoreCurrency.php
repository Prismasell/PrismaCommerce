<?php

namespace Modules\Currency\Services;

use Modules\Commerce\Contracts\StoreContextContract;
use Modules\Currency\Contracts\CurrencyRegistryContract;
use Modules\Currency\Data\Currency;

/**
 * Resolves the active store's currency definition. Uses the kernel's store
 * context (single-store placeholder or the Store module's database-backed
 * implementation), falling back to the default currency when the store's
 * currency is not defined.
 */
class StoreCurrency
{
    public function __construct(
        private readonly StoreContextContract $store,
        private readonly CurrencyRegistryContract $registry,
    ) {}

    public function current(): Currency
    {
        return $this->registry->get($this->store->currency())
            ?? $this->registry->default();
    }

    /**
     * Whether the active store's currency is a defined, enabled currency.
     */
    public function isSupported(): bool
    {
        return $this->registry->isEnabled($this->store->currency());
    }
}
