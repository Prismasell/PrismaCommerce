<?php

namespace Modules\Admin\Services;

use Modules\Admin\Contracts\DashboardRegistryContract;

class DashboardRegistry implements DashboardRegistryContract
{
    /**
     * @var array<string, array<string, mixed>>
     */
    private array $dashboards = [];

    public function register(string $key, string $label, string $class, ?string $permission = null, int $sort = 100, array $metadata = []): void
    {
        $this->dashboards[$key] = compact('key', 'label', 'class', 'permission', 'sort', 'metadata');
        $this->sort();
    }

    public function all(): array
    {
        return $this->dashboards;
    }

    public function get(string $key): ?array
    {
        return $this->dashboards[$key] ?? null;
    }

    private function sort(): void
    {
        uasort($this->dashboards, fn (array $left, array $right): int => $left['sort'] <=> $right['sort']);
    }
}
