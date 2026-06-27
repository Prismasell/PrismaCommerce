<?php

namespace Modules\Api\Tests\Feature;

use Tests\TestCase;

class ApiEnvelopeTest extends TestCase
{
    public function test_ping_returns_the_standard_success_envelope(): void
    {
        $response = $this->getJson('/api/v1/ping');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'errors' => null,
            ])
            ->assertJsonPath('data.message', 'pong')
            ->assertJsonPath('meta.version', 'v1')
            ->assertJsonStructure(['success', 'data', 'message', 'errors', 'meta' => ['version']]);
    }

    public function test_unknown_versioned_route_returns_error_envelope(): void
    {
        $response = $this->getJson('/api/v1/does-not-exist');

        $response->assertNotFound()
            ->assertJson(['success' => false])
            ->assertJsonPath('meta.version', 'v1');
    }

    public function test_unversioned_api_request_fails_with_error_envelope(): void
    {
        $response = $this->getJson('/api/ping');

        $response->assertNotFound()
            ->assertJson(['success' => false])
            ->assertJsonPath('meta.version', 'v1');
    }
}
