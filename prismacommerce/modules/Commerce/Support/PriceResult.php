<?php

namespace Modules\Commerce\Support;

/**
 * Resolved price for a sellable item: the base price, optional sale price, the
 * customer-visible final price, and whether the figures are tax-inclusive. The
 * concrete resolution lives in the Pricing module (M1B-06); the kernel only
 * defines the shape returned by PricingContract.
 */
final readonly class PriceResult
{
    public function __construct(
        public Money $base,
        public Money $final,
        public ?Money $sale = null,
        public bool $taxInclusive = false,
        public ?Money $compareAt = null,
    ) {}

    public function onSale(): bool
    {
        return $this->sale !== null && $this->sale->lessThan($this->base);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'base_minor' => $this->base->minorUnits,
            'final_minor' => $this->final->minorUnits,
            'sale_minor' => $this->sale?->minorUnits,
            'compare_at_minor' => $this->compareAt?->minorUnits,
            'currency' => $this->final->currency,
            'tax_inclusive' => $this->taxInclusive,
            'on_sale' => $this->onSale(),
        ];
    }
}
