<?php

namespace Modules\Search\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Commerce\Contracts\SearchIndexContract;
use Modules\Search\Console\SearchReindexCommand;
use Modules\Search\Services\DatabaseSearchIndex;

class SearchServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Default search driver. A real engine plugin re-binds this contract.
        $this->app->singleton(SearchIndexContract::class, DatabaseSearchIndex::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([SearchReindexCommand::class]);
        }

        Route::middleware('api')
            ->prefix('api/v1')
            ->name('api.v1.')
            ->group(__DIR__.'/../Routes/v1.php');
    }
}
