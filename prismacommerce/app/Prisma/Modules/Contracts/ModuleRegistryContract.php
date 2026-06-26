<?php

namespace App\Prisma\Modules\Contracts;

use App\Prisma\Modules\Data\ModuleManifest;
use Illuminate\Support\Collection;

interface ModuleRegistryContract
{
    /**
     * @return Collection<int, ModuleManifest>
     */
    public function all(): Collection;

    /**
     * Enabled modules ordered so that every module appears after the
     * dependencies it declares (dependency-first / topological order).
     *
     * @return Collection<int, ModuleManifest>
     */
    public function ordered(): Collection;

    public function find(string $slug): ?ModuleManifest;

    public function has(string $slug): bool;

    public function refresh(): void;
}
