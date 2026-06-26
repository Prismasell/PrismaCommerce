<?php

namespace Modules\Admin\Services;

use Modules\Admin\Contracts\PageRegistryContract;

class PageRegistry implements PageRegistryContract
{
    /**
     * @var array<string, array<string, mixed>>
     */
    private array $pages = [];

    public function register(string $key, string $class, ?string $permission = null, int $sort = 100, array $metadata = []): void
    {
        $this->pages[$key] = compact('key', 'class', 'permission', 'sort', 'metadata');
        $this->sort();
    }

    public function all(): array
    {
        return $this->pages;
    }

    public function get(string $key): ?array
    {
        return $this->pages[$key] ?? null;
    }

    private function sort(): void
    {
        uasort($this->pages, fn (array $left, array $right): int => $left['sort'] <=> $right['sort']);
    }
}
