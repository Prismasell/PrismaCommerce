<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Api\Http\Responses\ApiResponse;
use Modules\Settings\Contracts\SettingsRepositoryContract;

/**
 * Public, unauthenticated read of settings flagged `public`. Uses the shared
 * M1A-08 API response envelope. Only public settings are ever exposed here.
 */
class PublicSettingsController
{
    public function __invoke(SettingsRepositoryContract $settings): JsonResponse
    {
        return ApiResponse::success($settings->public());
    }
}
