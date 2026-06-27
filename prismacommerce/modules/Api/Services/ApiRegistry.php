<?php

namespace Modules\Api\Services;

use Modules\Api\Contracts\ApiRegistryContract;
use Modules\Api\Data\ApiEndpoint;

class ApiRegistry implements ApiRegistryContract
{
    /**
     * @var array<string, ApiEndpoint>
     */
    private array $endpoints = [];

    public function register(ApiEndpoint $endpoint): void
    {
        $this->endpoints[$endpoint->name] = $endpoint;
    }

    public function has(string $name): bool
    {
        return isset($this->endpoints[$name]);
    }

    public function get(string $name): ?ApiEndpoint
    {
        return $this->endpoints[$name] ?? null;
    }

    public function all(): array
    {
        return array_values($this->endpoints);
    }

    public function public(): array
    {
        return array_values(array_filter(
            $this->endpoints,
            fn (ApiEndpoint $endpoint): bool => $endpoint->public,
        ));
    }

    public function deprecated(): array
    {
        return array_values(array_filter(
            $this->endpoints,
            fn (ApiEndpoint $endpoint): bool => $endpoint->deprecated,
        ));
    }
}
