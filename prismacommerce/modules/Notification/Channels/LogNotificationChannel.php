<?php

namespace Modules\Notification\Channels;

use Illuminate\Support\Facades\Log;
use Modules\Commerce\Contracts\NotificationChannelContract;
use Modules\Commerce\Support\Notification;

/**
 * Built-in log channel: writes the notification to the application log. Useful
 * for local development and as a fallback sink.
 */
class LogNotificationChannel implements NotificationChannelContract
{
    public const KEY = 'log';

    public function key(): string
    {
        return self::KEY;
    }

    public function send(Notification $notification): void
    {
        Log::info('commerce.notification', $notification->toArray());
    }
}
