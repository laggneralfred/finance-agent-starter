<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\RefreshAiSuggestionsJob;
use App\Jobs\UpdateFredBenchmarksJob;
use App\Jobs\UpdatePolygonQuotesJob;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // --- Market & Economic Data ---
        $schedule->job(new UpdatePolygonQuotesJob)
            ->everyFifteenMinutes()
            ->between('06:00', '18:00')   // trading hours
            ->withoutOverlapping()
            ->onOneServer();

        $schedule->job(new UpdateFredBenchmarksJob)
            ->dailyAt('07:00')
            ->onOneServer();

        // --- Portfolio Data (CSV imports) ---
        $schedule->command('portfolio:import-monitor storage/app/portfolio_monitor.csv')
            ->dailyAt('18:00')
            ->onOneServer();

        $schedule->command('portfolio:import-snapshots storage/app/portfolio_snapshot.csv')
            ->dailyAt('18:05')
            ->onOneServer();

        // --- AI Suggestions cache refresh ---
        $schedule->job(new RefreshAiSuggestionsJob)
            ->everyThirtyMinutes()
            ->withoutOverlapping()
            ->onOneServer();

        // --- Housekeeping ---
        $schedule->command('model:prune', [
            '--model' => 'App\\Models\\AdviceLog',
            '--hours' => 720,   // 30 days
        ])->weekly()->onOneServer();

        $schedule->command('model:prune', [
            '--model' => 'App\\Models\\AdviceTransaction',
            '--hours' => 2160,  // 90 days
        ])->monthly()->onOneServer();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
