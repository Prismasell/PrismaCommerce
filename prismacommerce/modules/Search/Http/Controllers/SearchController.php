<?php

namespace Modules\Search\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Commerce\Contracts\SearchIndexContract;
use Modules\Search\Services\StorefrontCatalogProjector;

/**
 * Public catalog search over storefront-safe projections. Returns only the
 * projected payloads (never internal model data), for active products only.
 */
class SearchController
{
    public function index(Request $request, SearchIndexContract $search): JsonResponse
    {
        $query = (string) $request->query('q', '');

        $filters = array_filter([
            'type' => $request->query('type'),
        ], fn ($value): bool => $value !== null);

        $hits = $search->search(StorefrontCatalogProjector::INDEX, $query, $filters);

        return ApiResponse::success($hits, meta: ['count' => count($hits)]);
    }
}
