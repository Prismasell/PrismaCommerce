<?php

namespace Modules\Api\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Api\Contracts\ApiRegistryContract;
use Modules\Api\Http\Responses\ApiResponse;

/**
 * Admin-only API diagnostics. Requires authentication, the `api.access`
 * permission, and the `admin:read` token ability.
 */
class AdminDiagnosticsController
{
    public function __invoke(Request $request, ApiRegistryContract $registry): JsonResponse
    {
        return ApiResponse::success([
            'authenticated_as' => $request->user()->getAuthIdentifier(),
            'total_endpoints' => count($registry->all()),
            'deprecated_endpoints' => array_map(
                fn ($endpoint) => $endpoint->name,
                $registry->deprecated(),
            ),
        ]);
    }
}
