<?php

namespace Modules\Api\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Api\Http\Responses\ApiResponse;

/**
 * Public liveness endpoint used to verify the API envelope and versioning.
 */
class PingController
{
    public function __invoke(): JsonResponse
    {
        return ApiResponse::success([
            'message' => 'pong',
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
