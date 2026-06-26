<?php

namespace Modules\Admin\Services;

use Modules\Admin\Contracts\NavigationRegistryContract;

class NavigationRegistry implements NavigationRegistryContract
{
    /**
     * @var array<string, array<string, mixed>>
     */
    private array $items = [];

    public function register(string $key, string $label, string $url, ?string $permission = null, int $sort = 100, array $metadata = []): void
    {
        $this->items[$key] = compact('key', 'label', 'url', 'permission', 'sort', 'metadata');
        $this->sort();
    }

    public function all(): array
    {
        return $this->items;
    }

    public function get(string $key): ?array
    {
        return $this->items[$key] ?? null;
    }

    private function sort(): void
    {
        uasort($this->items, fn (array $left, array $right): int => $left['sort'] <=> $right['sort']);
    }
}
