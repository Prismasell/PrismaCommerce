<?php

namespace Modules\Notification\Channels;

use Modules\Commerce\Contracts\NotificationChannelContract;
use Modules\Commerce\Support\Notification;
use Modules\Notification\Models\NotificationRecord;

/**
 * Built-in database channel (the default): persists the notification as an
 * in-app / audit record. Dependency-free and the reference channel
 * implementation; mail/SMS/push channels are plugins.
 */
class DatabaseNotificationChannel implements NotificationChannelContract
{
    public const KEY = 'database';

    public function key(): string
    {
        return self::KEY;
    }

    public function send(Notification $notification): void
    {
        NotificationRecord::query()->create([
            'type' => $notification->type,
            'channel' => self::KEY,
            'recipient' => $notification->recipient,
            'data' => $notification->data,
            'subject' => $notification->subject,
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }
}
