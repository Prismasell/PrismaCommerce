<?php

namespace Modules\Api\Services;

use Modules\Api\Contracts\ApiRegistryContract;
use Modules\Api\Data\ApiEndpoint;

/**
 * Produces a minimal OpenAPI 3.1 document from the endpoint registry. This is a
 * foundation generator (paths + summaries + deprecation); request/response
 * schemas are filled in as real resource endpoints are added.
 */
class OpenApiGenerator
{
    public function __construct(
        private readonly ApiRegistryContract $registry,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function generate(): array
    {
        $paths = [];

        foreach ($this->registry->all() as $endpoint) {
            $paths['/'.ltrim($endpoint->uri, '/')][strtolower($endpoint->method)] = $this->operation($endpoint);
        }

        return [
            'openapi' => '3.1.0',
            'info' => [
                'title' => 'Prisma Commerce API',
                'version' => 'v1',
            ],
            'paths' => $paths,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function operation(ApiEndpoint $endpoint): array
    {
        $operation = [
            'summary' => $endpoint->summary,
            'operationId' => $endpoint->name,
            'deprecated' => $endpoint->deprecated,
        ];

        if ($endpoint->permission !== null) {
            $operation['security'] = [['sanctum' => [$endpoint->permission]]];
        }

        return $operation;
    }
}
