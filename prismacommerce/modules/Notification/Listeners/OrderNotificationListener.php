<?php

namespace Modules\Notification\Listeners;

use Modules\Commerce\Contracts\NotifierContract;
use Modules\Notification\Services\CommerceNotifications;
use Modules\Order\Events\OrderPlacedEvent;
use Modules\Order\Events\OrderStateChangedEvent;

/**
 * Bridges order domain events to commerce notifications: a placed order and each
 * status transition become a queued notification through the notifier.
 */
class OrderNotificationListener
{
    public function __construct(
        private readonly NotifierContract $notifier,
        private readonly CommerceNotifications $notifications,
    ) {}

    public function handleOrderPlaced(OrderPlacedEvent $event): void
    {
        $this->notifier->notify($this->notifications->orderPlaced($event->payload()));
    }

    public function handleStateChanged(OrderStateChangedEvent $event): void
    {
        $this->notifier->notify($this->notifications->orderStatusChanged($event->payload()));
    }
}
