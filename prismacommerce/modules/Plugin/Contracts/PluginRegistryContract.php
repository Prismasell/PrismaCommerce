<?php

namespace Modules\Plugin\Contracts;

use Illuminate\Support\Collection;
use Modules\Plugin\Data\PluginManifest;

interface PluginRegistryContract
{
    /**
     * All discovered, valid plugin manifests (any status).
     *
     * @return Collection<int, PluginManifest>
     */
    public function all(): Collection;

    public function find(string $slug): ?PluginManifest;

    public function has(string $slug): bool;

    public function refresh(): void;
}
