<?php

namespace Modules\Order\Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Models\Order;
use Tests\TestCase;

class OrderModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_gets_a_public_id_and_default_dimensions(): void
    {
        $order = Order::query()->create([
            'order_number' => 'PC-000001',
            'currency' => 'USD',
            'snapshot' => ['totals' => ['grand_total_minor' => 5198]],
        ]);

        $this->assertStringStartsWith('ord_', $order->public_id);
        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('unfulfilled', $order->fulfillment_status);
    }

    public function test_snapshot_casts_to_array_and_order_number_is_unique(): void
    {
        Order::query()->create(['order_number' => 'PC-000001', 'currency' => 'USD', 'snapshot' => ['x' => 1]]);

        $this->assertSame(1, Order::query()->first()->snapshot['x']);

        $this->expectException(QueryException::class);
        Order::query()->create(['order_number' => 'PC-000001', 'currency' => 'USD', 'snapshot' => []]);
    }

    public function test_order_has_items_history_and_refunds_relations(): void
    {
        $order = Order::query()->create(['order_number' => 'PC-000002', 'currency' => 'USD', 'snapshot' => []]);
        $order->items()->create([
            'variant_id' => 'var_a', 'sku' => 'SKU-A', 'quantity' => 2,
            'unit_price_minor' => 1000, 'line_subtotal_minor' => 2000, 'currency' => 'USD', 'snapshot' => [],
        ]);
        $order->statusHistory()->create(['to_status' => 'pending']);
        $order->refunds()->create(['amount_minor' => 500, 'currency' => 'USD']);

        $this->assertCount(1, $order->items);
        $this->assertStringStartsWith('oitm_', $order->items->first()->public_id);
        $this->assertStringStartsWith('osh_', $order->statusHistory->first()->public_id);
        $this->assertSame('requested', $order->refunds->first()->status);
    }
}
