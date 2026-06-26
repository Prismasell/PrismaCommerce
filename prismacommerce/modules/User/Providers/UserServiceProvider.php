<?php

namespace Modules\User\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\User\Contracts\TokenAbilityRegistryContract;
use Modules\User\Policies\UserPolicy;
use Modules\User\Services\TokenAbilityRegistry;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../Config/tokens.php', 'prisma-user-tokens');

        $this->app->singleton(TokenAbilityRegistryContract::class, function ($app): TokenAbilityRegistry {
            $registry = new TokenAbilityRegistry();

            foreach ((array) config('prisma-user-tokens.abilities', []) as $ability => $description) {
                $registry->register($ability, $description);
            }

            return $registry;
        });
    }

    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
    }
}
