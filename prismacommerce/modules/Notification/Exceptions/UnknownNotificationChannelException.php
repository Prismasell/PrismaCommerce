<?php

namespace Modules\Notification\Exceptions;

use Modules\Commerce\Exceptions\CommerceException;

/**
 * Thrown when a notification channel key is not registered.
 */
class UnknownNotificationChannelException extends CommerceException
{
    public static function for(string $key): self
    {
        return new self("No notification channel registered for key [{$key}].");
    }
}
