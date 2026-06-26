<?php

namespace Modules\Settings\Services;

use Modules\Settings\Contracts\SettingsRegistryContract;
use Modules\Settings\Data\SettingDefinition;
use Modules\Settings\Exceptions\SettingDefinitionException;
use Modules\Settings\Support\SecretGuard;
use Modules\Settings\Support\SettingTypeValidator;

class SettingsRegistry implements SettingsRegistryContract
{
    /**
     * @var array<string, SettingDefinition>
     */
    private array $definitions = [];

    public function register(SettingDefinition $definition): void
    {
        if (isset($this->definitions[$definition->key])) {
            throw SettingDefinitionException::duplicateKey($definition->key);
        }

        if (! SettingTypeValidator::isKnownType($definition->type)) {
            throw SettingDefinitionException::unknownType($definition->key, $definition->type);
        }

        if (SecretGuard::isSecretLikeKey($definition->key)) {
            throw SettingDefinitionException::secretLikeKey($definition->key);
        }

        $this->definitions[$definition->key] = $definition;
    }

    public function has(string $key): bool
    {
        return isset($this->definitions[$key]);
    }

    public function get(string $key): ?SettingDefinition
    {
        return $this->definitions[$key] ?? null;
    }

    public function all(): array
    {
        return $this->definitions;
    }

    public function forGroup(string $group): array
    {
        return array_filter(
            $this->definitions,
            fn (SettingDefinition $definition): bool => $definition->group === $group,
        );
    }

    public function publicDefinitions(): array
    {
        return array_filter(
            $this->definitions,
            fn (SettingDefinition $definition): bool => $definition->public,
        );
    }
}
