<?php

namespace Modules\Settings\Contracts;

interface SettingsRepositoryContract
{
    public function has(string $key): bool;

    public function get(string $key, mixed $default = null): mixed;

    public function set(string $key, mixed $value): void;

    public function forget(string $key): void;

    /**
     * Resolved values for every registered setting (defaults overlaid with
     * stored values).
     *
     * @return array<string, mixed>
     */
    public function all(): array;

    /**
     * Resolved values for settings flagged public only.
     *
     * @return array<string, mixed>
     */
    public function public(): array;
}
