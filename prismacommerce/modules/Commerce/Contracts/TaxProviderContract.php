<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\TaxAmount;

/**
 * Tax calculation operations. Implemented by the Tax module (M1B-07) and
 * extensible by tax provider plugins.
 */
interface TaxProviderContract
{
    public function lineTax(Money $taxableAmount, string $taxClass, Address $destination): TaxAmount;

    /**
     * @param  array<int, array<string, mixed>>  $lines
     * @return array<int, TaxAmount>
     */
    public function cartTax(array $lines, Address $destination): array;

    public function shippingTax(Money $shippingAmount, Address $destination): TaxAmount;
}
