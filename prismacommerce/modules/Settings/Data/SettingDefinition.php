<?php

namespace Modules\Settings\Data;

/**
 * Immutable description (schema) of a single setting. Definitions live in code
 * and are registered by modules; the stored value lives in the database.
 */
final readonly class SettingDefinition
{
    /**
     * @param  array<int, string>  $rules  Extra validation hints for the type.
     */
    public function __construct(
        public string $key,
        public string $group,
        public string $type,
        public mixed $default = null,
        public bool $public = false,
        public ?string $description = null,
        public string $version = '1.0.0',
        public array $rules = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            key: $data['key'],
            group: $data['group'],
            type: $data['type'],
            default: $data['default'] ?? null,
            public: (bool) ($data['public'] ?? false),
            description: $data['description'] ?? null,
            version: $data['version'] ?? '1.0.0',
            rules: $data['rules'] ?? [],
        );
    }
}
