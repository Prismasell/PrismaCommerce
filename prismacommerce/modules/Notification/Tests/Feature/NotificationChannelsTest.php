<?php

namespace Modules\Notification\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Commerce\Contracts\ExtensionRegistryContract;
use Modules\Commerce\Contracts\NotificationChannelContract;
use Modules\Commerce\Support\Notification;
use Modules\Notification\Channels\DatabaseNotificationChannel;
use Modules\Notification\Exceptions\UnknownNotificationChannelException;
use Modules\Notification\Models\NotificationRecord;
use Modules\Notification\Services\NotificationChannelRegistry;
use Tests\TestCase;

class NotificationChannelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_channel_is_the_default_and_registered(): void
    {
        $registry = app(NotificationChannelRegistry::class);

        $this->assertSame('database', $registry->defaultKey());
        $this->assertInstanceOf(DatabaseNotificationChannel::class, $registry->get('database'));
        $this->assertContains('log', $registry->keys());
        $this->assertContains('database', app(ExtensionRegistryContract::class)->for('notification.channels'));
    }

    public function test_database_channel_stores_a_record(): void
    {
        app(DatabaseNotificationChannel::class)->send(new Notification(
            type: 'order.placed',
            recipient: ['order_id' => 'ord_1'],
            data: ['order_number' => 'PC-000001'],
            subject: 'Your order was placed',
        ));

        $record = NotificationRecord::query()->firstOrFail();
        $this->assertStringStartsWith('ntf_', $record->public_id);
        $this->assertSame('order.placed', $record->type);
        $this->assertSame('database', $record->channel);
        $this->assertSame('ord_1', $record->recipient['order_id']);
        $this->assertNotNull($record->sent_at);
    }

    public function test_a_plugin_can_register_a_channel_by_key(): void
    {
        $registry = app(NotificationChannelRegistry::class);
        $registry->register('fake', $this->fakeChannel());

        $this->assertTrue($registry->has('fake'));
        $this->assertSame('fake', $registry->get('fake')->key());
        $this->assertSame('database', $registry->defaultKey()); // non-default registration
    }

    public function test_unknown_channel_throws(): void
    {
        $this->expectException(UnknownNotificationChannelException::class);
        app(NotificationChannelRegistry::class)->get('nope');
    }

    private function fakeChannel(): NotificationChannelContract
    {
        return new class implements NotificationChannelContract
        {
            public function key(): string
            {
                return 'fake';
            }

            public function send(Notification $notification): void {}
        };
    }
}
