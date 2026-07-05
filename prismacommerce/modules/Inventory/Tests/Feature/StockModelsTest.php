<?php

namespace Modules\Inventory\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Inventory\Enums\ReservationStatus;
use Modules\Inventory\Enums\StockMovementType;
use Modules\Inventory\Models\StockItem;
use Modules\Inventory\Models\StockMovement;
use Modules\Inventory\Models\StockReservation;
use Tests\TestCase;

class StockModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_item_gets_a_prefixed_public_id_and_computes_availability(): void
    {
        $item = StockItem::query()->create([
            'sku' => 'WIDGET-1',
            'on_hand' => 10,
            'reserved' => 3,
        ]);

        $this->assertStringStartsWith('stk_', $item->public_id);
        $this->assertSame(7, $item->available());
        $this->assertFalse($item->isLow());
    }

    public function test_availability_is_floored_at_zero(): void
    {
        $item = new StockItem(['on_hand' => 2, 'reserved' => 5]);

        $this->assertSame(0, $item->available());
    }

    public function test_low_stock_threshold_flags_low_availability(): void
    {
        $item = new StockItem(['on_hand' => 4, 'reserved' => 2, 'low_stock_threshold' => 2]);

        $this->assertTrue($item->isLow());

        $item->low_stock_threshold = 1;
        $this->assertFalse($item->isLow());
    }

    public function test_reservation_and_movement_cast_their_enums(): void
    {
        $reservation = StockReservation::query()->create([
            'sku' => 'WIDGET-1',
            'quantity' => 2,
            'reference' => 'order-1',
            'status' => ReservationStatus::Held,
        ]);

        $movement = StockMovement::query()->create([
            'sku' => 'WIDGET-1',
            'type' => StockMovementType::Received,
            'quantity' => 10,
        ]);

        $this->assertSame(ReservationStatus::Held, $reservation->fresh()->status);
        $this->assertStringStartsWith('rsv_', $reservation->public_id);
        $this->assertSame(StockMovementType::Received, $movement->fresh()->type);
        $this->assertStringStartsWith('mvt_', $movement->public_id);
    }
}
