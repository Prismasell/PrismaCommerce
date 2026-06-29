<?php

namespace Modules\Commerce\Support;

use InvalidArgumentException;

/**
 * Builds consistent, validated commerce event names of the form
 * `<prefix>.<segment>[.<segment>...]` (e.g. commerce.order.created). The prefix
 * is configurable via prisma-commerce.event_prefix.
 */
final class EventName
{
    public static function prefix(): string
    {
        return (string) config('prisma-commerce.event_prefix', 'commerce');
    }

    public static function make(string ...$segments): string
    {
        if ($segments === []) {
            throw new InvalidArgumentException('An event name requires at least one segment.');
        }

        foreach ($segments as $segment) {
            if (! preg_match('/^[a-z0-9][a-z0-9-]*$/', $segment)) {
                throw new InvalidArgumentException("Invalid event segment [{$segment}]. Use lowercase letters, numbers, and hyphens.");
            }
        }

        return implode('.', [self::prefix(), ...$segments]);
    }
}
