<?php

namespace Modules\Api\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Api\Contracts\ApiRegistryContract;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Api\Services\OpenApiGenerator;

class DiagnosticsController
{
    public function index(ApiRegistryContract $registry): JsonResponse
    {
        return ApiResponse::success([
            'version' => ApiResponse::VERSION,
            'endpoint_count' => count($registry->all()),
            'deprecated_count' => count($registry->deprecated()),
            'endpoints' => array_map(
                fn ($endpoint) => $endpoint->toArray(),
                $registry->public(),
            ),
        ]);
    }

    public function openapi(OpenApiGenerator $generator): JsonResponse
    {
        return ApiResponse::success($generator->generate());
    }
}
