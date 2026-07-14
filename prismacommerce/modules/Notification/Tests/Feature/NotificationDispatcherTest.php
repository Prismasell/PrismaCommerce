<?php

namespace Modules\Notification\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Modules\Commerce\Contracts\NotifierContract;
use Modules\Commerce\Support\Notification;
use Modules\Notification\Jobs\SendNotificationJob;
use Modules\Notification\Models\NotificationRecord;
use Modules\Notification\Services\CommerceNotifications;
use Modules\Notification\Services\NotificationDispatcher;
use Tests\TestCase;

class NotificationDispatcherTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_is_bound_as_the_kernel_notifier(): void
    {
        $this->assertInstanceOf(NotificationDispatcher::class, app(NotifierContract::class));
    }

    public function test_notify_queues_a_job_for_the_default_channel(): void
    {
        Bus::fake();

        app(NotifierContract::class)->notify(new Notification('order.placed', ['order_id' => 'ord_1']));

        Bus::assertDispatched(SendNotificationJob::class);
    }

    public function test_notify_queues_a_job_per_requested_channel(): void
    {
        Bus::fake();

        app(NotifierContract::class)->notify(new Notification(
            type: 'order.placed',
            channels: ['database', 'log'],
        ));

        Bus::assertDispatchedTimes(SendNotificationJob::class, 2);
    }

    public function test_queued_job_sends_through_the_channel(): void
    {
        // Sync queue: notify runs the job, which stores a database record.
        app(NotifierContract::class)->notify(new Notification(
            type: 'order.placed',
            recipient: ['order_id' => 'ord_1'],
            data: ['order_number' => 'PC-000001'],
        ));

        $record = NotificationRecord::query()->firstOrFail();
        $this->assertSame('order.placed', $record->type);
        $this->assertSame('database', $record->channel);
    }

    public function test_order_notification_builders_shape_the_notification(): void
    {
        $builders = app(CommerceNotifications::class);

        $placed = $builders->orderPlaced(['order_id' => 'ord_1', 'order_number' => 'PC-000001']);
        $this->assertSame('order.placed', $placed->type);
        $this->assertSame('ord_1', $placed->recipient['order_id']);
        $this->assertStringContainsString('PC-000001', (string) $placed->subject);

        $changed = $builders->orderStatusChanged(['order_id' => 'ord_1', 'to' => 'confirmed']);
        $this->assertSame('order.confirmed', $changed->type);
    }
}
