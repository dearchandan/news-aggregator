<?php

namespace App\Providers;

use App\Repositories\ArticleRepository;
use App\Services\NewsAggregatorService;
use App\Services\NewsProviders\GuardianProvider;
use App\Services\NewsProviders\NewsApiProvider;
use App\Services\NewsProviders\NewYorkTimesProvider;
use Illuminate\Support\ServiceProvider;

class NewsServiceProvider extends ServiceProvider
{
    /**
     * Register services
     */
    public function register(): void
    {
        // Register repository
        $this->app->singleton(ArticleRepository::class);

        // Register news providers
        $this->app->singleton(NewsApiProvider::class);
        $this->app->singleton(GuardianProvider::class);
        $this->app->singleton(NewYorkTimesProvider::class);

        // Register aggregator service
        $this->app->singleton(NewsAggregatorService::class, function ($app) {
            return new NewsAggregatorService(
                $app->make(ArticleRepository::class)
            );
        });
    }

    /**
     * Bootstrap services
     */
    public function boot(): void
    {
        //
    }
}