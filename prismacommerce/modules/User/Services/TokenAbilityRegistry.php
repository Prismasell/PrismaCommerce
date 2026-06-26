<?php

namespace Modules\User\Services;

use Modules\User\Contracts\TokenAbilityRegistryContract;

class TokenAbilityRegistry implements TokenAbilityRegistryContract
{
    /**
     * @var array<string, string>
     */
    private array $abilities = [];

    public function register(string $ability, string $description): void
    {
        $this->abilities[$ability] = $description;
    }

    public function has(string $ability): bool
    {
        return array_key_exists($ability, $this->abilities);
    }

    public function abilities(): array
    {
        return array_keys($this->abilities);
    }

    public function all(): array
    {
        return $this->abilities;
    }
}
