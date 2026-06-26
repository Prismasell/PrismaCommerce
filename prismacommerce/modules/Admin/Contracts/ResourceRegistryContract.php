<?php

namespace Modules\Admin\Contracts;

interface ResourceRegistryContract
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function register(string $key, string $class, ?string $permission = null, int $sort = 100, array $metadata = []): void;

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array;

    public function get(string $key): ?array;
}
