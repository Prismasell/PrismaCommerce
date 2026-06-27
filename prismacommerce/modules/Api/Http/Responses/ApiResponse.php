<?php

namespace Modules\Api\Http\Responses;

use Illuminate\Http\JsonResponse;

/**
 * Builds the standard Prisma API response envelope:
 * { success, data, message, errors, meta:{version} }.
 */
class ApiResponse
{
    public const VERSION = 'v1';

    /**
     * @param  array<string, mixed>  $meta
     */
    public static function success(
        mixed $data = null,
        ?string $message = null,
        array $meta = [],
        int $status = 200,
    ): JsonResponse {
        return self::make(true, $data, $message, null, $meta, $status);
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    public static function error(
        string $message,
        mixed $errors = null,
        int $status = 400,
        array $meta = [],
    ): JsonResponse {
        return self::make(false, null, $message, $errors, $meta, $status);
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private static function make(
        bool $success,
        mixed $data,
        ?string $message,
        mixed $errors,
        array $meta,
        int $status,
    ): JsonResponse {
        return new JsonResponse([
            'success' => $success,
            'data' => $data,
            'message' => $message,
            'errors' => $errors,
            'meta' => array_merge(['version' => self::VERSION], $meta),
        ], $status);
    }
}
