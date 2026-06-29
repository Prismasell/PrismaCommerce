<?php

namespace Modules\Commerce\Contracts;

/**
 * A registry of commerce extension points. Modules declare named extension
 * points; plugins register handlers/contracts against them without modifying
 * core files. The kernel stores registrations only — invocation semantics are
 * defined by each extension point's owner.
 */
interface ExtensionRegistryContract
{
    public function register(string $point, mixed $handler): void;

    public function has(string $point): bool;

    /**
     * @return array<int, mixed>
     */
    public function for(string $point): array;

    /**
     * @return array<string, array<int, mixed>>
     */
    public function all(): array;
}
