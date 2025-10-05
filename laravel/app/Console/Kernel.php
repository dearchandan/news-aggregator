<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Fetch news articles every hour
        $schedule->command('news:fetch')
                 ->hourly()
                 ->withoutOverlapping()
                 ->runInBackground();

        // Cleanup old articles daily at 2 AM
        $schedule->command('news:cleanup --days=30')
                 ->dailyAt('02:00')
                 ->withoutOverlapping();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}