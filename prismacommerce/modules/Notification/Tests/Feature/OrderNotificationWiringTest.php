<?php

namespace Modules\Notification\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Notification\Models\NotificationRecord;
use Modules\Order\Events\OrderPlacedEvent;
use Modules\Order\Events\OrderStateChangedEvent;
use Tests\TestCase;

class OrderNotificationWiringTest extends TestCase
{
    use RefreshDatabase;

    public function test_placing_an_order_sends_a_notification(): void
    {
        event(new OrderPlacedEvent('ord_1', 'PC-000001', 1000, 'USD'));

        $record = NotificationRecord::query()->where('type', 'order.placed')->firstOrFail();
        $this->assertSame('ord_1', $record->recipient['order_id']);
        $this->assertSame('PC-000001', $record->data['order_number']);
    }

    public function test_status_change_sends_a_notification(): void
    {
        event(new OrderStateChangedEvent('ord_1', 'pending', 'confirmed', 'system'));

        $this->assertTrue(
            NotificationRecord::query()->where('type', 'order.confirmed')->exists(),
        );
    }
}
