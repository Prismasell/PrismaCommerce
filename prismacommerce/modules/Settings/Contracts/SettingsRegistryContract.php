<?php

namespace Modules\Settings\Contracts;

use Modules\Settings\Data\SettingDefinition;

interface SettingsRegistryContract
{
    public function register(SettingDefinition $definition): void;

    public function has(string $key): bool;

    public function get(string $key): ?SettingDefinition;

    /**
     * @return array<string, SettingDefinition>
     */
    public function all(): array;

    /**
     * @return array<string, SettingDefinition>
     */
    public function forGroup(string $group): array;

    /**
     * @return array<string, SettingDefinition>
     */
    public function publicDefinitions(): array;
}
