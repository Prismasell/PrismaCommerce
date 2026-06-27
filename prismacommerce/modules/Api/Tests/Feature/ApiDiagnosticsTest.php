<?php

namespace Modules\Api\Tests\Feature;

use Tests\TestCase;

class ApiDiagnosticsTest extends TestCase
{
    public function test_diagnostics_endpoint_reports_registered_endpoints(): void
    {
        $response = $this->getJson('/api/v1/diagnostics');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.version', 'v1')
            ->assertJsonStructure([
                'data' => ['version', 'endpoint_count', 'deprecated_count', 'endpoints'],
            ]);

        $this->assertGreaterThanOrEqual(4, $response->json('data.endpoint_count'));
    }

    public function test_openapi_endpoint_returns_a_document(): void
    {
        $response = $this->getJson('/api/v1/openapi.json');

        $response->assertOk()
            ->assertJsonPath('data.openapi', '3.1.0')
            ->assertJsonPath('data.info.version', 'v1');
    }
}
