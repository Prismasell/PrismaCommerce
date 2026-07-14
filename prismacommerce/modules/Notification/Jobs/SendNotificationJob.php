<?php

namespace Modules\Notification\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Commerce\Support\Notification;
use Modules\Notification\Services\NotificationChannelRegistry;

/**
 * Delivers one notification through one channel, out of band. Carries the
 * notification as a plain array so it serializes cleanly onto the queue.
 */
class SendNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * @param  array<string, mixed>  $notification
     */
    public function __construct(
        private readonly array $notification,
        private readonly string $channelKey,
    ) {}

    public function handle(NotificationChannelRegistry $registry): void
    {
        $registry->get($this->channelKey)->send(Notification::fromArray($this->notification));
    }
}
