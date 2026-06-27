<?php

namespace Modules\Api\Tests\Unit;

use Modules\Api\Contracts\ApiRegistryContract;
use Modules\Api\Data\ApiEndpoint;
use Modules\Api\Services\ApiRegistry;
use Modules\Api\Services\OpenApiGenerator;
use Tests\TestCase;

class ApiRegistryTest extends TestCase
{
    public function test_foundation_endpoints_are_registered(): void
    {
        $registry = app(ApiRegistryContract::class);

        $this->assertTrue($registry->has('ping'));
        $this->assertTrue($registry->has('diagnostics'));
        $this->assertTrue($registry->has('settings.public'));
        $this->assertSame('api/v1/ping', $registry->get('ping')->uri);
    }

    public function test_registry_separates_public_and_deprecated_endpoints(): void
    {
        $registry = new ApiRegistry;
        $registry->register(new ApiEndpoint('GET', 'api/v1/a', 'a', 'A', public: true));
        $registry->register(new ApiEndpoint('GET', 'api/v1/b', 'b', 'B', public: false));
        $registry->register(new ApiEndpoint('GET', 'api/v1/old', 'old', 'Old', public: false, deprecated: true, deprecationMessage: 'Use a.'));

        $this->assertCount(3, $registry->all());
        $this->assertSame(['a'], array_map(fn ($e) => $e->name, $registry->public()));
        $this->assertSame(['old'], array_map(fn ($e) => $e->name, $registry->deprecated()));
    }

    public function test_openapi_generator_builds_paths_from_registry(): void
    {
        $registry = new ApiRegistry;
        $registry->register(new ApiEndpoint('GET', 'api/v1/ping', 'ping', 'Liveness check.'));

        $document = (new OpenApiGenerator($registry))->generate();

        $this->assertSame('3.1.0', $document['openapi']);
        $this->assertArrayHasKey('/api/v1/ping', $document['paths']);
        $this->assertSame('Liveness check.', $document['paths']['/api/v1/ping']['get']['summary']);
    }
}
