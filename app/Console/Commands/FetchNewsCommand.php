<?php

namespace App\Console\Commands;

use App\Services\NewsAggregatorService;
use App\Services\NewsProviders\GuardianProvider;
use App\Services\NewsProviders\NewsApiProvider;
use App\Services\NewsProviders\NewYorkTimesProvider;
use Illuminate\Console\Command;

class FetchNewsCommand extends Command
{
    protected $signature = 'news:fetch 
                          {--category= : Fetch articles from specific category}
                          {--query= : Search query for articles}';

    protected $description = 'Fetch news articles from all configured providers';

    public function handle(NewsAggregatorService $service): int
    {
        $this->info('Starting news aggregation...');

        // Register all providers
        $service->registerProvider(app(NewsApiProvider::class));
        $service->registerProvider(app(GuardianProvider::class));
        $service->registerProvider(app(NewYorkTimesProvider::class));

        $category = $this->option('category');
        $query = $this->option('query');

        $stats = $service->aggregateArticles($category, $query);

        $this->info("Aggregation complete!");
        $this->info("Total articles fetched: {$stats['total_fetched']}");
        $this->info("Total articles saved: {$stats['total_saved']}");

        $this->newLine();
        $this->table(
            ['Provider', 'Fetched', 'Saved', 'Errors'],
            collect($stats['providers'])->map(function ($data, $provider) {
                return [
                    $provider,
                    $data['fetched'],
                    $data['saved'],
                    $data['errors'] ?? 0,
                ];
            })
        );

        return self::SUCCESS;
    }
}