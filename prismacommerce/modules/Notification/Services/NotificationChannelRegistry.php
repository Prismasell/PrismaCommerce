<?php

namespace Modules\Notification\Services;

use Modules\Commerce\Contracts\ExtensionRegistryContract;
use Modules\Commerce\Contracts\NotificationChannelContract;
use Modules\Notification\Exceptions\UnknownNotificationChannelException;

/**
 * Registry of notification channels keyed by key. This is the
 * `notification.channels` extension point: plugins register a
 * NotificationChannelContract (instance or container-resolvable class) without
 * editing core. Registrations mirror into the shared ExtensionRegistry.
 */
class NotificationChannelRegistry
{
    /**
     * @var array<string, NotificationChannelContract|class-string<NotificationChannelContract>>
     */
    private array $channels = [];

    private ?string $default = null;

    public function __construct(
        private readonly ExtensionRegistryContract $extensions,
    ) {}

    /**
     * @param  NotificationChannelContract|class-string<NotificationChannelContract>  $channel
     */
    public function register(string $key, NotificationChannelContract|string $channel, bool $default = false): void
    {
        $this->channels[$key] = $channel;
        $this->extensions->register('notification.channels', $key);

        if ($default || $this->default === null) {
            $this->default = $key;
        }
    }

    public function has(string $key): bool
    {
        return isset($this->channels[$key]);
    }

    public function get(string $key): NotificationChannelContract
    {
        $channel = $this->channels[$key] ?? throw UnknownNotificationChannelException::for($key);

        return is_string($channel) ? app($channel) : $channel;
    }

    public function defaultKey(): ?string
    {
        return $this->default;
    }

    /**
     * @return array<int, string>
     */
    public function keys(): array
    {
        return array_keys($this->channels);
    }
}
