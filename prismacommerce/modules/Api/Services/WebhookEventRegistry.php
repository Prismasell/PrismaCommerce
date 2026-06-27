<?php

namespace Modules\Api\Services;

use Modules\Api\Contracts\WebhookEventRegistryContract;

class WebhookEventRegistry implements WebhookEventRegistryContract
{
    /**
     * @var array<string, string>
     */
    private array $events = [];

    public function register(string $event, string $description): void
    {
        $this->events[$event] = $description;
    }

    public function has(string $event): bool
    {
        return isset($this->events[$event]);
    }

    public function all(): array
    {
        return $this->events;
    }
}
