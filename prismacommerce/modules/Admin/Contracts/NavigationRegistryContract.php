<?php

namespace Modules\Admin\Contracts;

interface NavigationRegistryContract
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function register(string $key, string $label, string $url, ?string $permission = null, int $sort = 100, array $metadata = []): void;

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array;

    public function get(string $key): ?array;
}
