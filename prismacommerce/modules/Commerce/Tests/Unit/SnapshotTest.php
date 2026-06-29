<?php

namespace Modules\Commerce\Tests\Unit;

use Modules\Commerce\Contracts\SnapshotableContract;
use Modules\Commerce\Support\Snapshot;
use Tests\TestCase;

class SnapshotTest extends TestCase
{
    public function test_capture_stores_data_with_a_timestamp(): void
    {
        $snapshot = Snapshot::capture(['price' => ['minor' => 1999, 'currency' => 'USD']]);

        $this->assertSame(1999, $snapshot->get('price.minor'));
        $this->assertSame('USD', $snapshot->get('price.currency'));
        $this->assertSame('fallback', $snapshot->get('missing', 'fallback'));
        $this->assertNotEmpty($snapshot->capturedAt);
    }

    public function test_it_round_trips_through_array(): void
    {
        $snapshot = Snapshot::capture(['sku' => 'ABC-1']);

        $restored = Snapshot::fromArray($snapshot->toArray());

        $this->assertSame($snapshot->data, $restored->data);
        $this->assertSame($snapshot->capturedAt, $restored->capturedAt);
    }

    public function test_snapshotable_contract_can_be_implemented(): void
    {
        $entity = new class implements SnapshotableContract
        {
            public function toSnapshot(): Snapshot
            {
                return Snapshot::capture(['name' => 'Widget']);
            }
        };

        $this->assertSame('Widget', $entity->toSnapshot()->get('name'));
    }
}
