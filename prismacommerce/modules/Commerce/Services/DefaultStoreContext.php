<?php

namespace Modules\Commerce\Services;

use Modules\Commerce\Contracts\StoreContextContract;

/**
 * Single-store placeholder store context. It exposes no persisted store and
 * falls back to configured defaults, so commerce primitives can be store-aware
 * before the Store Foundation (M1B-04) lands.
 */
final class DefaultStoreContext implements StoreContextContract
{
    public function storeId(): ?string
    {
        return null;
    }

    public function currency(): string
    {
        return (string) config('prisma-commerce.default_currency', 'USD');
    }

    public function locale(): string
    {
        return (string) config('app.locale', 'en');
    }
}
