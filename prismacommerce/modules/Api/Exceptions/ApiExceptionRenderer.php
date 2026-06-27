<?php

namespace Modules\Api\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Modules\Api\Http\Responses\ApiResponse;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/**
 * Renders exceptions for /api/* requests as the standard response envelope with
 * an appropriate HTTP status code.
 */
class ApiExceptionRenderer
{
    public function render(Throwable $exception): JsonResponse
    {
        return match (true) {
            $exception instanceof ValidationException => ApiResponse::error(
                'The given data was invalid.',
                $exception->errors(),
                422,
            ),
            $exception instanceof AuthenticationException => ApiResponse::error(
                'Unauthenticated.',
                null,
                401,
            ),
            $exception instanceof AuthorizationException => ApiResponse::error(
                'This action is unauthorized.',
                null,
                403,
            ),
            $exception instanceof ModelNotFoundException => ApiResponse::error(
                'Resource not found.',
                null,
                404,
            ),
            $exception instanceof HttpExceptionInterface => ApiResponse::error(
                $this->httpMessage($exception),
                null,
                $exception->getStatusCode(),
            ),
            default => ApiResponse::error(
                config('app.debug') ? $exception->getMessage() : 'Server error.',
                null,
                500,
            ),
        };
    }

    private function httpMessage(HttpExceptionInterface $exception): string
    {
        $message = $exception->getMessage();

        if ($message !== '') {
            return $message;
        }

        return match ($exception->getStatusCode()) {
            403 => 'This action is unauthorized.',
            404 => 'Not found. API requests must target a supported version, e.g. /api/v1.',
            405 => 'Method not allowed.',
            429 => 'Too many requests.',
            default => 'Request failed.',
        };
    }
}
