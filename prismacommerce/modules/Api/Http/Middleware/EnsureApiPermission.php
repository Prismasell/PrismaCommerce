<?php

namespace Modules\Api\Http\Middleware;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards admin/integration API routes: requires an authenticated user holding
 * the given permission, and (optionally) a Sanctum token ability/scope.
 *
 * Usage: ->middleware('api.permission:settings.manage,admin:write')
 */
class EnsureApiPermission
{
    public function handle(Request $request, Closure $next, string $permission, ?string $ability = null): Response
    {
        $user = $request->user();

        if ($user === null) {
            throw new AuthenticationException;
        }

        if (! $user->can($permission)) {
            throw new AuthorizationException;
        }

        if ($ability !== null && method_exists($user, 'tokenCan') && ! $user->tokenCan($ability)) {
            throw new AuthorizationException;
        }

        return $next($request);
    }
}
