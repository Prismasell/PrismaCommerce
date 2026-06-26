<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Settings\Contracts\SettingsRepositoryContract;

/**
 * Public, unauthenticated read of settings flagged `public`. Deliberately
 * minimal — M1A-08 formalizes the API response envelope, versioning, and
 * rate limiting. Only public settings are ever exposed here.
 */
class PublicSettingsController
{
    public function __invoke(SettingsRepositoryContract $settings): JsonResponse
    {
        return response()->json([
            'data' => $settings->public(),
            'meta' => ['version' => 'v1'],
        ]);
    }
}
