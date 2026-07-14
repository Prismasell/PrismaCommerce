<?php

namespace Modules\Commerce\Contracts;

use Modules\Commerce\Support\Notification;

/**
 * Entry point for sending a commerce notification. Implemented by the
 * Notification module (M1B-19): resolves target channels and dispatches queued
 * deliveries.
 */
interface NotifierContract
{
    public function notify(Notification $notification): void;
}
