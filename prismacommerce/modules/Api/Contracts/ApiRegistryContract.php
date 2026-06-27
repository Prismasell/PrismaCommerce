<?php

namespace Modules\Api\Contracts;

use Modules\Api\Data\ApiEndpoint;

interface ApiRegistryContract
{
    public function register(ApiEndpoint $endpoint): void;

    public function has(string $name): bool;

    public function get(string $name): ?ApiEndpoint;

    /**
     * @return array<int, ApiEndpoint>
     */
    public function all(): array;

    /**
     * @return array<int, ApiEndpoint>
     */
    public function public(): array;

    /**
     * @return array<int, ApiEndpoint>
     */
    public function deprecated(): array;
}
