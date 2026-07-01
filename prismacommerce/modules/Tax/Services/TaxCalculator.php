<?php

namespace Modules\Tax\Services;

use Modules\Commerce\Contracts\TaxProviderContract;
use Modules\Commerce\Support\Address;
use Modules\Commerce\Support\Money;
use Modules\Commerce\Support\TaxAmount;
use Modules\Tax\Models\TaxRate;

/**
 * Default tax calculator. Matches the destination to a zone, finds the rate for
 * the tax class, and computes line/cart/shipping tax (exclusive or inclusive),
 * returning snapshot-ready TaxAmount values. Falls back to zero tax when no zone
 * or rate matches. Bound as TaxProviderContract — the swappable extension point.
 */
class TaxCalculator implements TaxProviderContract
{
    public function __construct(
        private readonly ZoneMatcher $matcher,
    ) {}

    public function lineTax(Money $taxableAmount, string $taxClass, Address $destination): TaxAmount
    {
        $rate = $this->rateFor($taxClass, $destination);
        $rateValue = $rate?->rate ?? 0.0;
        $inclusive = $rate?->inclusive ?? false;

        if ($inclusive && $rateValue > 0) {
            $net = (int) round($taxableAmount->minorUnits / (1 + $rateValue));
            $taxMinor = $taxableAmount->minorUnits - $net;
        } else {
            $taxMinor = (int) round($taxableAmount->minorUnits * $rateValue);
        }

        return new TaxAmount(
            new Money($taxMinor, $taxableAmount->currency),
            $taxableAmount,
            $rateValue,
            $inclusive,
            $taxClass,
        );
    }

    public function cartTax(array $lines, Address $destination): array
    {
        return array_map(fn (array $line): TaxAmount => $this->lineTax(
            new Money((int) ($line['taxable_minor'] ?? 0), (string) ($line['currency'] ?? 'USD')),
            (string) ($line['tax_class'] ?? config('prisma-tax.default_class', 'standard')),
            $destination,
        ), $lines);
    }

    public function shippingTax(Money $shippingAmount, Address $destination): TaxAmount
    {
        return $this->lineTax(
            $shippingAmount,
            (string) config('prisma-tax.shipping_tax_class', 'standard'),
            $destination,
        );
    }

    private function rateFor(string $taxClass, Address $destination): ?TaxRate
    {
        $zone = $this->matcher->match($destination);

        if ($zone === null) {
            return null;
        }

        return TaxRate::query()
            ->where('tax_zone_id', $zone->id)
            ->where('tax_class', $taxClass)
            ->orderByDesc('priority')
            ->first();
    }
}
