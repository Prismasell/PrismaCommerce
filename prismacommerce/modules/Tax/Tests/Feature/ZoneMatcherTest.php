<?php

namespace Modules\Tax\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Modules\Commerce\Support\Address;
use Modules\Tax\Models\TaxZone;
use Modules\Tax\Services\ZoneMatcher;
use Tests\TestCase;

class ZoneMatcherTest extends TestCase
{
    use RefreshDatabase;

    public function test_tax_tables_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('tax_zones', ['public_id', 'country_code', 'region', 'priority']));
        $this->assertTrue(Schema::hasColumns('tax_rates', ['public_id', 'tax_zone_id', 'tax_class', 'rate', 'inclusive']));
    }

    public function test_it_matches_country_wide_zone(): void
    {
        TaxZone::query()->create(['name' => 'US', 'country_code' => 'US']);

        $zone = app(ZoneMatcher::class)->match(new Address('1 St', 'City', 'US'));

        $this->assertNotNull($zone);
        $this->assertSame('US', $zone->country_code);
    }

    public function test_region_specific_zone_is_preferred(): void
    {
        TaxZone::query()->create(['name' => 'US', 'country_code' => 'US']);
        TaxZone::query()->create(['name' => 'California', 'country_code' => 'US', 'region' => 'CA']);

        $zone = app(ZoneMatcher::class)->match(new Address('1 St', 'LA', 'US', region: 'CA'));

        $this->assertSame('California', $zone->name);
    }

    public function test_no_match_returns_null(): void
    {
        $this->assertNull(app(ZoneMatcher::class)->match(new Address('1 St', 'City', 'FR')));
    }
}
