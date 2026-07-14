<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\Notification;

/**
 * A notification delivery channel (database, mail, SMS, push, …). Plugins
 * implement this and register it under a key with the channel registry — the
 * notification.channels extension point — without editing core.
 */
interface NotificationChannelContract
{
    /**
     * The channel's stable key (e.g. "mail").
     */
    public function key(): string;

    public function send(Notification $notification): void;
}
