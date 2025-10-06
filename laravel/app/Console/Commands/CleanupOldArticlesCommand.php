<?php

namespace App\Console\Commands;

use App\Services\NewsAggregatorService;
use Illuminate\Console\Command;

class CleanupOldArticlesCommand extends Command
{
    protected $signature = 'news:cleanup {--days=30 : Number of days to keep articles}';

    protected $description = 'Delete articles older than specified days';

    public function handle(NewsAggregatorService $service): int
    {
        $days = (int) $this->option('days');

        if ($this->confirm("Delete articles older than {$days} days?", true)) {
            $deleted = $service->cleanupOldArticles($days);
            $this->info("Deleted {$deleted} old articles.");
            return self::SUCCESS;
        }

        $this->info('Cleanup cancelled.');
        return self::SUCCESS;
    }
}