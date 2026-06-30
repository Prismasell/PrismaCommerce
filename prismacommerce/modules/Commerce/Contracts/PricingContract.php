<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\PriceResult;

/**
 * Resolves the price of a sellable variant — base, sale, and customer-visible
 * final price, currency, rounding, and tax inclusivity. Implemented by the
 * Pricing module (M1B-06).
 */
interface PricingContract
{
    public function resolve(string $variantId, ?string $customerId = null, ?string $currency = null): PriceResult;
}
