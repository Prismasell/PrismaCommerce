<?php

namespace Modules\Plugin\Data;

use Modules\Plugin\Enums\PluginStatus;
use Modules\Plugin\Enums\TrustLevel;
use Modules\Plugin\Exceptions\InvalidPluginManifestException;

final readonly class PluginManifest
{
    /**
     * @param  array<int, string>  $capabilities
     * @param  array<string, string>  $requires
     * @param  array<int, string>  $depends
     * @param  array<int, string>  $providers
     * @param  array<int, string>  $permissions
     */
    public function __construct(
        public string $name,
        public string $slug,
        public string $version,
        public PluginStatus $status,
        public TrustLevel $trustLevel,
        public string $path,
        public ?string $author = null,
        public ?string $type = null,
        public ?string $description = null,
        public array $capabilities = [],
        public array $requires = [],
        public array $depends = [],
        public array $providers = [],
        public array $permissions = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $allowedCapabilities
     */
    public static function fromArray(array $data, string $pluginPath, array $allowedCapabilities): self
    {
        foreach (['name', 'slug', 'version'] as $field) {
            if (! isset($data[$field]) || ! is_string($data[$field]) || trim($data[$field]) === '') {
                throw InvalidPluginManifestException::missingField($pluginPath, $field);
            }
        }

        if (! preg_match('/^[a-z0-9][a-z0-9-]*$/', $data['slug'])) {
            throw InvalidPluginManifestException::invalidSlug($pluginPath, $data['slug']);
        }

        $status = self::resolveStatus($data['status'] ?? PluginStatus::Inactive->value, $pluginPath);
        $trustLevel = self::resolveTrustLevel($data['trust_level'] ?? TrustLevel::Untrusted->value, $pluginPath);
        $capabilities = self::resolveCapabilities($data['capabilities'] ?? [], $allowedCapabilities, $pluginPath);

        return new self(
            name: $data['name'],
            slug: $data['slug'],
            version: $data['version'],
            status: $status,
            trustLevel: $trustLevel,
            path: $pluginPath,
            author: isset($data['author']) && is_string($data['author']) ? $data['author'] : null,
            type: isset($data['type']) && is_string($data['type']) ? $data['type'] : null,
            description: isset($data['description']) && is_string($data['description']) ? $data['description'] : null,
            capabilities: $capabilities,
            requires: self::stringMap($data['requires'] ?? []),
            depends: self::stringList($data['depends'] ?? []),
            providers: self::stringList($data['providers'] ?? []),
            permissions: self::stringList($data['permissions'] ?? []),
        );
    }

    private static function resolveStatus(string $status, string $pluginPath): PluginStatus
    {
        return PluginStatus::tryFrom($status)
            ?? throw InvalidPluginManifestException::invalidStatus(
                $pluginPath,
                $status,
                array_map(fn (PluginStatus $case): string => $case->value, PluginStatus::cases()),
            );
    }

    private static function resolveTrustLevel(string $trustLevel, string $pluginPath): TrustLevel
    {
        return TrustLevel::tryFrom($trustLevel)
            ?? throw InvalidPluginManifestException::invalidTrustLevel(
                $pluginPath,
                $trustLevel,
                array_map(fn (TrustLevel $case): string => $case->value, TrustLevel::cases()),
            );
    }

    /**
     * @param  array<int, string>  $allowed
     * @return array<int, string>
     */
    private static function resolveCapabilities(mixed $capabilities, array $allowed, string $pluginPath): array
    {
        $capabilities = self::stringList($capabilities);

        foreach ($capabilities as $capability) {
            if (! in_array($capability, $allowed, true)) {
                throw InvalidPluginManifestException::invalidCapability($pluginPath, $capability, $allowed);
            }
        }

        return $capabilities;
    }

    public function hasCapability(string $capability): bool
    {
        return in_array($capability, $this->capabilities, true);
    }

    /**
     * @return array<int, string>
     */
    private static function stringList(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter($value, is_string(...)));
    }

    /**
     * @return array<string, string>
     */
    private static function stringMap(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_filter($value, is_string(...));
    }
}
