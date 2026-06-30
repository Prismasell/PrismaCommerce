<?php

namespace Modules\Store\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Store\Services\StoreContext;

/**
 * Public store configuration endpoint for storefronts/headless clients. Exposes
 * the public id only — never the internal database id.
 */
class StoreController
{
    public function __invoke(StoreContext $context): JsonResponse
    {
        $store = $context->current();

        if ($store === null) {
            return ApiResponse::error('No active store configured.', null, 404);
        }

        return ApiResponse::success([
            'id' => $store->public_id,
            'name' => $store->name,
            'slug' => $store->slug,
            'currency' => $store->currency,
            'locale' => $store->locale,
            'timezone' => $store->timezone,
        ]);
    }
}
