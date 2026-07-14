<?php

namespace Modules\Webhook\Listeners;

use Modules\Commerce\Contracts\CommerceEventContract;
use Modules\Commerce\Contracts\WebhookPublisherContract;

/**
 * Bridges commerce domain events (which implement CommerceEventContract) to the
 * webhook publisher, so any published commerce event fans out to subscribers.
 */
class PublishCommerceEvent
{
    public function __construct(
        private readonly WebhookPublisherContract $publisher,
    ) {}

    public function handle(CommerceEventContract $event): void
    {
        $this->publisher->publish($event->name(), $event->payload());
    }
}
