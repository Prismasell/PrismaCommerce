<?php

namespace Modules\Api\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Modules\Api\Contracts\ApiRegistryContract;
use Modules\Api\Contracts\WebhookEventRegistryContract;
use Modules\Api\Contracts\WebhookSignerContract;
use Modules\Api\Data\ApiEndpoint;
use Modules\Api\Http\Middleware\EnsureApiPermission;
use Modules\Api\Http\Middleware\EnsureIdempotency;
use Modules\Api\Services\ApiRegistry;
use Modules\Api\Services\HmacWebhookSigner;
use Modules\Api\Services\WebhookEventRegistry;

class ApiServiceProvider extends ServiceProvider
{
    /**
     * Foundation endpoint catalogue. Real resource endpoints are registered by
     * their own modules in later milestones.
     *
     * @var array<int, array<string, mixed>>
     */
    private const FOUNDATION_ENDPOINTS = [
        ['method' => 'GET', 'uri' => 'api/v1/ping', 'name' => 'ping', 'summary' => 'Liveness check.'],
        ['method' => 'GET', 'uri' => 'api/v1/diagnostics', 'name' => 'diagnostics', 'summary' => 'API foundation diagnostics.'],
        ['method' => 'GET', 'uri' => 'api/v1/openapi.json', 'name' => 'openapi', 'summary' => 'Minimal OpenAPI document.'],
        ['method' => 'GET', 'uri' => 'api/v1/settings/public', 'name' => 'settings.public', 'summary' => 'Public settings.'],
        ['method' => 'GET', 'uri' => 'api/v1/admin/diagnostics', 'name' => 'admin.diagnostics', 'summary' => 'Admin API diagnostics.', 'permission' => 'api.access', 'public' => false],
    ];

    public function register(): void
    {
        $this->app->singleton(ApiRegistryContract::class, ApiRegistry::class);
        $this->app->singleton(WebhookEventRegistryContract::class, WebhookEventRegistry::class);
        $this->app->singleton(WebhookSignerContract::class, HmacWebhookSigner::class);
        $this->app->alias(ApiRegistryContract::class, 'prisma.api');
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('api.permission', EnsureApiPermission::class);
        $router->aliasMiddleware('api.idempotent', EnsureIdempotency::class);

        $this->registerRateLimiters();

        $registry = $this->app->make(ApiRegistryContract::class);

        foreach (self::FOUNDATION_ENDPOINTS as $endpoint) {
            $registry->register(ApiEndpoint::fromArray($endpoint));
        }

        $webhooks = $this->app->make(WebhookEventRegistryContract::class);
        $webhooks->register('api.test', 'Test webhook event used to verify delivery wiring.');
    }

    /**
     * Tiered rate limiters. `api` is the default for the middleware group;
     * public/admin/integration tiers are applied per route group.
     */
    private function registerRateLimiters(): void
    {
        $byUserOrIp = fn (Request $request) => $request->user()?->getAuthIdentifier() ?: $request->ip();

        RateLimiter::for('api', fn (Request $request): Limit => Limit::perMinute(60)->by($byUserOrIp($request)));
        RateLimiter::for('api-public', fn (Request $request): Limit => Limit::perMinute(60)->by($request->ip()));
        RateLimiter::for('api-admin', fn (Request $request): Limit => Limit::perMinute(120)->by($byUserOrIp($request)));
        RateLimiter::for('api-integration', fn (Request $request): Limit => Limit::perMinute(300)->by($byUserOrIp($request)));
    }
}
