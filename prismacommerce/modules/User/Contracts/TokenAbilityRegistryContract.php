<?php

namespace Modules\User\Contracts;

interface TokenAbilityRegistryContract
{
    public function register(string $ability, string $description): void;

    public function has(string $ability): bool;

    /**
     * @return array<int, string>
     */
    public function abilities(): array;

    /**
     * @return array<string, string>
     */
    public function all(): array;
}
