<?php

namespace Modules\Theme\Contracts;

use Illuminate\Support\Collection;
use Modules\Theme\Data\ThemeManifest;

interface ThemeRegistryContract
{
    /**
     * @return Collection<int, ThemeManifest>
     */
    public function all(): Collection;

    public function find(string $slug): ?ThemeManifest;

    public function has(string $slug): bool;

    public function refresh(): void;
}
