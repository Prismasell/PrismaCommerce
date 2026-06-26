<?php

namespace Modules\Admin\Services;

use Modules\Admin\Contracts\WidgetRegistryContract;

class WidgetRegistry implements WidgetRegistryContract
{
    /**
     * @var array<string, array<string, mixed>>
     */
    private array $widgets = [];

    public function register(string $key, string $class, ?string $permission = null, int $sort = 100, array $metadata = []): void
    {
        $this->widgets[$key] = compact('key', 'class', 'permission', 'sort', 'metadata');
        $this->sort();
    }

    public function all(): array
    {
        return $this->widgets;
    }

    public function get(string $key): ?array
    {
        return $this->widgets[$key] ?? null;
    }

    private function sort(): void
    {
        uasort($this->widgets, fn (array $left, array $right): int => $left['sort'] <=> $right['sort']);
    }
}
