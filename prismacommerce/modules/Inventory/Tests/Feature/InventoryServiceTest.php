<?php

namespace Modules\Inventory\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Modules\Commerce\Contracts\InventoryContract;
use Modules\Commerce\Support\Sku;
use Modules\Inventory\Enums\ReservationStatus;
use Modules\Inventory\Enums\StockMovementType;
use Modules\Inventory\Events\StockLowEvent;
use Modules\Inventory\Exceptions\InsufficientStockException;
use Modules\Inventory\Models\StockItem;
use Modules\Inventory\Models\StockMovement;
use Modules\Inventory\Models\StockReservation;
use Modules\Inventory\Services\InventoryService;
use Tests\TestCase;

class InventoryServiceTest extends TestCase
{
    use RefreshDatabase;

    private InventoryService $inventory;

    private Sku $sku;

    protected function setUp(): void
    {
        parent::setUp();

        $this->inventory = app(InventoryService::class);
        $this->sku = new Sku('WIDGET-1');
    }

    public function test_it_is_bound_as_the_kernel_inventory_contract(): void
    {
        $this->assertInstanceOf(InventoryService::class, app(InventoryContract::class));
    }

    public function test_receive_adds_stock_and_records_a_movement(): void
    {
        $item = $this->inventory->receive($this->sku, 10, 'po-1');

        $this->assertSame(10, $item->on_hand);
        $this->assertSame(10, $this->inventory->availableQuantity($this->sku));
        $this->assertDatabaseHas('stock_movements', [
            'sku' => 'WIDGET-1',
            'type' => StockMovementType::Received->value,
            'quantity' => 10,
        ]);
    }

    public function test_reserve_reduces_availability_without_touching_on_hand(): void
    {
        $this->inventory->receive($this->sku, 10);

        $reservationId = $this->inventory->reserve($this->sku, 4, 'order-1');

        $this->assertStringStartsWith('rsv_', $reservationId);
        $this->assertSame(6, $this->inventory->availableQuantity($this->sku));
        $this->assertSame(10, StockItem::query()->where('sku', 'WIDGET-1')->value('on_hand'));
        $this->assertTrue($this->inventory->available($this->sku, 6));
        $this->assertFalse($this->inventory->available($this->sku, 7));
    }

    public function test_reserving_more_than_available_throws_and_leaves_stock_untouched(): void
    {
        $this->inventory->receive($this->sku, 3);

        try {
            $this->inventory->reserve($this->sku, 5, 'order-1');
            $this->fail('Expected InsufficientStockException.');
        } catch (InsufficientStockException) {
            // expected
        }

        $this->assertSame(3, $this->inventory->availableQuantity($this->sku));
        $this->assertDatabaseCount('stock_reservations', 0);
    }

    public function test_release_returns_reserved_stock_to_available(): void
    {
        $this->inventory->receive($this->sku, 10);
        $reservationId = $this->inventory->reserve($this->sku, 4, 'order-1');

        $this->inventory->release($reservationId);

        $this->assertSame(10, $this->inventory->availableQuantity($this->sku));
        $this->assertSame(ReservationStatus::Released, StockReservation::query()
            ->where('public_id', $reservationId)->first()->status);
    }

    public function test_commit_removes_stock_from_on_hand_and_records_a_movement(): void
    {
        $this->inventory->receive($this->sku, 10);
        $reservationId = $this->inventory->reserve($this->sku, 4, 'order-1');

        $this->inventory->commit($reservationId);

        $item = StockItem::query()->where('sku', 'WIDGET-1')->first();
        $this->assertSame(6, $item->on_hand);
        $this->assertSame(0, $item->reserved);
        $this->assertSame(6, $this->inventory->availableQuantity($this->sku));
        $this->assertSame(ReservationStatus::Committed, StockReservation::query()
            ->where('public_id', $reservationId)->first()->status);
        $this->assertDatabaseHas('stock_movements', [
            'sku' => 'WIDGET-1',
            'type' => StockMovementType::Committed->value,
            'quantity' => -4,
        ]);
    }

    public function test_commit_and_release_are_idempotent_after_the_reservation_settles(): void
    {
        $this->inventory->receive($this->sku, 10);
        $reservationId = $this->inventory->reserve($this->sku, 4, 'order-1');
        $this->inventory->commit($reservationId);

        // A second commit and a late release must not double-decrement.
        $this->inventory->commit($reservationId);
        $this->inventory->release($reservationId);

        $item = StockItem::query()->where('sku', 'WIDGET-1')->first();
        $this->assertSame(6, $item->on_hand);
        $this->assertSame(0, $item->reserved);
        $this->assertSame(1, StockMovement::query()
            ->where('type', StockMovementType::Committed->value)->count());
    }

    public function test_low_stock_event_fires_when_availability_drops_to_threshold(): void
    {
        Event::fake([StockLowEvent::class]);

        StockItem::query()->create([
            'sku' => 'WIDGET-1',
            'on_hand' => 5,
            'low_stock_threshold' => 2,
        ]);

        $this->inventory->reserve($this->sku, 3, 'order-1'); // available 5 -> 2

        Event::assertDispatched(StockLowEvent::class, function (StockLowEvent $event): bool {
            return $event->sku === 'WIDGET-1' && $event->available === 2 && $event->threshold === 2;
        });
    }

    public function test_no_low_stock_event_when_above_threshold(): void
    {
        Event::fake([StockLowEvent::class]);

        StockItem::query()->create([
            'sku' => 'WIDGET-1',
            'on_hand' => 10,
            'low_stock_threshold' => 2,
        ]);

        $this->inventory->reserve($this->sku, 3, 'order-1'); // available 10 -> 7

        Event::assertNotDispatched(StockLowEvent::class);
    }
}
