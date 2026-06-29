<?php

namespace Modules\Commerce\Services;

use Modules\Commerce\Contracts\ExtensionRegistryContract;

class ExtensionRegistry implements ExtensionRegistryContract
{
    /**
     * @var array<string, array<int, mixed>>
     */
    private array $extensions = [];

    public function register(string $point, mixed $handler): void
    {
        $this->extensions[$point][] = $handler;
    }

    public function has(string $point): bool
    {
        return ! empty($this->extensions[$point]);
    }

    public function for(string $point): array
    {
        return $this->extensions[$point] ?? [];
    }

    public function all(): array
    {
        return $this->extensions;
    }
}
