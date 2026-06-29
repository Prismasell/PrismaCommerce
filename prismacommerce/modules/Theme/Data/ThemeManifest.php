<?php

namespace Modules\Theme\Data;

use Modules\Theme\Enums\ThemeStatus;
use Modules\Theme\Enums\TrustLevel;
use Modules\Theme\Exceptions\InvalidThemeManifestException;

final readonly class ThemeManifest
{
    private const STRUCTURE_KEYS = ['layouts', 'sections', 'blocks', 'assets'];

    /**
     * @param  array<int, string>  $capabilities
     * @param  array<int, string>  $supports
     * @param  array<string, string>  $requires
     * @param  array<int, string>  $layouts
     * @param  array<int, string>  $sections
     * @param  array<int, string>  $blocks
     * @param  array<int, string>  $assets
     */
    public function __construct(
        public string $name,
        public string $slug,
        public string $version,
        public ThemeStatus $status,
        public TrustLevel $trustLevel,
        public string $path,
        public ?string $author = null,
        public ?string $description = null,
        public ?string $parent = null,
        public ?string $screenshot = null,
        public array $capabilities = [],
        public array $supports = [],
        public array $requires = [],
        public array $layouts = [],
        public array $sections = [],
        public array $blocks = [],
        public array $assets = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $allowedCapabilities
     */
    public static function fromArray(array $data, string $themePath, array $allowedCapabilities): self
    {
        foreach (['name', 'slug', 'version'] as $field) {
            if (! isset($data[$field]) || ! is_string($data[$field]) || trim($data[$field]) === '') {
                throw InvalidThemeManifestException::missingField($themePath, $field);
            }
        }

        if (! preg_match('/^[a-z0-9][a-z0-9-]*$/', $data['slug'])) {
            throw InvalidThemeManifestException::invalidSlug($themePath, $data['slug']);
        }

        $status = self::resolveStatus($data['status'] ?? ThemeStatus::Available->value, $themePath);
        $trustLevel = self::resolveTrustLevel($data['trust_level'] ?? TrustLevel::Untrusted->value, $themePath);
        $capabilities = self::resolveCapabilities($data['capabilities'] ?? [], $allowedCapabilities, $themePath);

        foreach (self::STRUCTURE_KEYS as $key) {
            self::assertStringList($data[$key] ?? [], $key, $themePath);
        }

        return new self(
            name: $data['name'],
            slug: $data['slug'],
            version: $data['version'],
            status: $status,
            trustLevel: $trustLevel,
            path: $themePath,
            author: isset($data['author']) && is_string($data['author']) ? $data['author'] : null,
            description: isset($data['description']) && is_string($data['description']) ? $data['description'] : null,
            parent: isset($data['parent']) && is_string($data['parent']) ? $data['parent'] : null,
            screenshot: isset($data['screenshot']) && is_string($data['screenshot']) ? $data['screenshot'] : null,
            capabilities: $capabilities,
            supports: self::stringList($data['supports'] ?? []),
            requires: self::stringMap($data['requires'] ?? []),
            layouts: self::stringList($data['layouts'] ?? []),
            sections: self::stringList($data['sections'] ?? []),
            blocks: self::stringList($data['blocks'] ?? []),
            assets: self::stringList($data['assets'] ?? []),
        );
    }

    public function hasParent(): bool
    {
        return $this->parent !== null;
    }

    private static function resolveStatus(string $status, string $themePath): ThemeStatus
    {
        return ThemeStatus::tryFrom($status)
            ?? throw InvalidThemeManifestException::invalidStatus(
                $themePath,
                $status,
                array_map(fn (ThemeStatus $case): string => $case->value, ThemeStatus::cases()),
            );
    }

    private static function resolveTrustLevel(string $trustLevel, string $themePath): TrustLevel
    {
        return TrustLevel::tryFrom($trustLevel)
            ?? throw InvalidThemeManifestException::invalidTrustLevel(
                $themePath,
                $trustLevel,
                array_map(fn (TrustLevel $case): string => $case->value, TrustLevel::cases()),
            );
    }

    /**
     * @param  array<int, string>  $allowed
     * @return array<int, string>
     */
    private static function resolveCapabilities(mixed $capabilities, array $allowed, string $themePath): array
    {
        $capabilities = self::stringList($capabilities);

        foreach ($capabilities as $capability) {
            if (! in_array($capability, $allowed, true)) {
                throw InvalidThemeManifestException::forbiddenCapability($themePath, $capability, $allowed);
            }
        }

        return $capabilities;
    }

    private static function assertStringList(mixed $value, string $key, string $themePath): void
    {
        if ($value === []) {
            return;
        }

        if (! is_array($value) || array_filter($value, fn ($item): bool => ! is_string($item)) !== []) {
            throw InvalidThemeManifestException::invalidStructure($themePath, $key);
        }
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
