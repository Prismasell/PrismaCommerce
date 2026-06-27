<?php

namespace Modules\Api\Tests\Feature;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Modules\Api\Http\Responses\ApiResponse;
use Tests\TestCase;

class IdempotencyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::post('/api/v1/_test/idempotency', fn () => ApiResponse::success(['id' => (string) Str::uuid()]))
            ->middleware('api.idempotent');
    }

    public function test_same_idempotency_key_replays_the_first_response(): void
    {
        $headers = ['Idempotency-Key' => 'key-123'];

        $first = $this->postJson('/api/v1/_test/idempotency', [], $headers)->json('data.id');
        $second = $this->postJson('/api/v1/_test/idempotency', [], $headers)->json('data.id');

        $this->assertSame($first, $second);
    }

    public function test_requests_without_a_key_are_not_replayed(): void
    {
        $first = $this->postJson('/api/v1/_test/idempotency')->json('data.id');
        $second = $this->postJson('/api/v1/_test/idempotency')->json('data.id');

        $this->assertNotSame($first, $second);
    }

    public function test_different_keys_are_not_replayed(): void
    {
        $first = $this->postJson('/api/v1/_test/idempotency', [], ['Idempotency-Key' => 'a'])->json('data.id');
        $second = $this->postJson('/api/v1/_test/idempotency', [], ['Idempotency-Key' => 'b'])->json('data.id');

        $this->assertNotSame($first, $second);
    }
}
