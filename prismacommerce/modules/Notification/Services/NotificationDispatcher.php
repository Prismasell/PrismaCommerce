<?php

namespace Modules\Notification\Services;

use Modules\Commerce\Contracts\NotifierContract;
use Modules\Commerce\Support\Notification;
use Modules\Notification\Jobs\SendNotificationJob;

/**
 * Implements the kernel NotifierContract. Resolves a notification's target
 * channels (its own list, or the default channel) and queues a delivery per
 * channel so sending never blocks the request.
 */
class NotificationDispatcher implements NotifierContract
{
    public function __construct(
        private readonly NotificationChannelRegistry $channels,
    ) {}

    public function notify(Notification $notification): void
    {
        $targets = $notification->channels !== []
            ? $notification->channels
            : array_filter([$this->channels->defaultKey()]);

        foreach ($targets as $channelKey) {
            if ($this->channels->has($channelKey)) {
                SendNotificationJob::dispatch($notification->toArray(), $channelKey);
            }
        }
    }
}
