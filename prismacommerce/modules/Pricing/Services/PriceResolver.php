<?php

namespace Modules\Pricing\Services;

use Illuminate\Support\Carbon;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\PriceResult;
use Modules\Pricing\Models\Price;
use Modules\Pricing\Models\PriceList;

/**
 * Resolves the effective price for a priceable: base amount, compare-at, and an
 * active sale price honoring its optional window. Returns the kernel PriceResult.
 */
class PriceResolver
{
    /**
     * @param  string  $priceableType  e.g. 'variant'
     * @param  string  $priceableId  the priceable's public id
     */
    public function resolve(
        string $priceableType,
        string $priceableId,
        ?string $currency = null,
        ?Carbon $at = null,
    ): ?PriceResult {
        $list = PriceList::query()->default()->first();

        if ($list === null) {
            return null;
        }

        $currency ??= $list->currency;
        $at ??= Carbon::now();

        $price = Price::query()
            ->where('price_list_id', $list->id)
            ->where('priceable_type', $priceableType)
            ->where('priceable_id', $priceableId)
            ->where('currency', $currency)
            ->first();

        if ($price === null) {
            return null;
        }

        $base = $price->amount();
        $sale = $this->activeSale($price, $at);

        return new PriceResult(
            base: $base,
            final: $sale ?? $base,
            sale: $sale,
            taxInclusive: false,
            compareAt: $price->compareAt(),
        );
    }

    private function activeSale(Price $price, Carbon $at): ?Money
    {
        if ($price->sale_minor === null) {
            return null;
        }

        if ($price->sale_starts_at !== null && $at->lt($price->sale_starts_at)) {
            return null;
        }

        if ($price->sale_ends_at !== null && $at->gt($price->sale_ends_at)) {
            return null;
        }

        return $price->sale();
    }
}
