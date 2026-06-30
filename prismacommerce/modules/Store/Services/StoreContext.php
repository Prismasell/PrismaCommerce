<?php

namespace Modules\Store\Services;

use Modules\Commerce\Contracts\StoreContextContract;
use Modules\Store\Models\Store;
use Throwable;

/**
 * Database-backed store context. Resolves the active default store (per request)
 * and exposes its public id, currency, and locale. Falls back to configured
 * defaults when no store is resolved or the table is not migrated yet, so the
 * application boots safely before the default store is seeded.
 */
class StoreContext implements StoreContextContract
{
    private ?Store $resolved = null;

    private bool $attempted = false;

    public function current(): ?Store
    {
        if (! $this->attempted) {
            $this->attempted = true;

            try {
                $this->resolved = Store::query()->default()->active()->first()
                    ?? Store::query()->active()->first();
            } catch (Throwable) {
                $this->resolved = null;
            }
        }

        return $this->resolved;
    }

    public function storeId(): ?string
    {
        return $this->current()?->public_id;
    }

    public function currency(): string
    {
        return $this->current()?->currency
            ?? (string) config('prisma-commerce.default_currency', 'USD');
    }

    public function locale(): string
    {
        return $this->current()?->locale
            ?? (string) config('app.locale', 'en');
    }
}
