<?php

namespace Modules\Api\Data;

/**
 * Metadata describing a single registered API endpoint. Used for diagnostics,
 * OpenAPI generation, and deprecation reporting. Route registration itself
 * lives in the version route files; this is the catalogue entry.
 */
final readonly class ApiEndpoint
{
    public function __construct(
        public string $method,
        public string $uri,
        public string $name,
        public string $summary,
        public string $version = 'v1',
        public ?string $permission = null,
        public bool $public = true,
        public bool $deprecated = false,
        public ?string $deprecationMessage = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            method: strtoupper($data['method']),
            uri: $data['uri'],
            name: $data['name'],
            summary: $data['summary'],
            version: $data['version'] ?? 'v1',
            permission: $data['permission'] ?? null,
            public: (bool) ($data['public'] ?? true),
            deprecated: (bool) ($data['deprecated'] ?? false),
            deprecationMessage: $data['deprecation_message'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'method' => $this->method,
            'uri' => $this->uri,
            'name' => $this->name,
            'summary' => $this->summary,
            'version' => $this->version,
            'permission' => $this->permission,
            'public' => $this->public,
            'deprecated' => $this->deprecated,
            'deprecation_message' => $this->deprecationMessage,
        ];
    }
}
