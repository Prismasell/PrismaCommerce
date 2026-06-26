<?php

namespace Modules\Admin\Services;

use Modules\Admin\Contracts\ResourceRegistryContract;

class ResourceRegistry implements ResourceRegistryContract
{
    /**
     * @var array<string, array<string, mixed>>
     */
    private array $resources = [];

    public function register(string $key, string $class, ?string $permission = null, int $sort = 100, array $metadata = []): void
    {
        $this->resources[$key] = compact('key', 'class', 'permission', 'sort', 'metadata');
        $this->sort();
    }

    public function all(): array
    {
        return $this->resources;
    }

    public function get(string $key): ?array
    {
        return $this->resources[$key] ?? null;
    }

    private function sort(): void
    {
        uasort($this->resources, fn (array $left, array $right): int => $left['sort'] <=> $right['sort']);
    }
}
