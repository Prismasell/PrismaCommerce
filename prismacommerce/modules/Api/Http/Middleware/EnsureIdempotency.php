<?php

namespace Modules\Api\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Foundation idempotency for unsafe API requests. When an `Idempotency-Key`
 * header is present, the first successful response is cached and replayed for
 * subsequent identical requests, so retries do not double-apply side effects.
 */
class EnsureIdempotency
{
    private const TTL_HOURS = 24;

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethodSafe() || ! $request->hasHeader('Idempotency-Key')) {
            return $next($request);
        }

        $cacheKey = $this->cacheKey($request);

        if (Cache::has($cacheKey)) {
            $stored = Cache::get($cacheKey);

            return response($stored['content'], $stored['status'])
                ->header('Content-Type', 'application/json')
                ->header('Idempotency-Replayed', 'true');
        }

        $response = $next($request);

        if ($response->getStatusCode() < 400) {
            Cache::put($cacheKey, [
                'content' => $response->getContent(),
                'status' => $response->getStatusCode(),
            ], now()->addHours(self::TTL_HOURS));
        }

        return $response;
    }

    private function cacheKey(Request $request): string
    {
        return 'api:idempotency:'.sha1(implode('|', [
            $request->method(),
            $request->path(),
            $request->header('Idempotency-Key'),
            (string) ($request->user()?->getAuthIdentifier() ?? 'guest'),
        ]));
    }
}
