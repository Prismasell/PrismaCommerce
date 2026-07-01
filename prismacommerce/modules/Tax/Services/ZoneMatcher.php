<?php

namespace Modules\Tax\Services;

use Modules\Commerce\Support\Address;
use Modules\Tax\Models\TaxZone;

/**
 * Matches a destination address to a tax zone. A region-specific zone is
 * preferred over a country-wide zone; ties break on priority.
 */
class ZoneMatcher
{
    public function match(Address $address): ?TaxZone
    {
        $zones = TaxZone::query()
            ->where('country_code', $address->countryCode)
            ->orderByDesc('priority')
            ->get();

        $regionMatch = $zones->first(fn (TaxZone $zone): bool => $zone->region !== null
            && $address->region !== null
            && strcasecmp($zone->region, $address->region) === 0);

        return $regionMatch ?? $zones->first(fn (TaxZone $zone): bool => $zone->region === null);
    }
}
