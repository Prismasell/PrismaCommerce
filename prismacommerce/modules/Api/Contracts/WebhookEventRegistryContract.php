<?php

namespace Modules\Api\Contracts;

interface WebhookEventRegistryContract
{
    public function register(string $event, string $description): void;

    public function has(string $event): bool;

    /**
     * @return array<string, string>
     */
    public function all(): array;
}
