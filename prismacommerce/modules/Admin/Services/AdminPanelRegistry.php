<?php

namespace Modules\Admin\Services;

use Modules\Admin\Contracts\AdminPanelContract;

class AdminPanelRegistry
{
    /**
     * @var array<string, AdminPanelContract>
     */
    private array $panels = [];

    public function register(AdminPanelContract $panel): void
    {
        $this->panels[$panel->id()] = $panel;
    }

    public function get(string $id): ?AdminPanelContract
    {
        return $this->panels[$id] ?? null;
    }

    /**
     * @return array<string, AdminPanelContract>
     */
    public function all(): array
    {
        return $this->panels;
    }
}
