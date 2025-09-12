<?php

use Illuminate\Support\Facades\Schedule;
use App\Jobs\UpdatePolygonQuotesJob;
use App\Jobs\UpdateFredBenchmarksJob;
use App\Jobs\RefreshAiSuggestionsJob;

// Optional: If you use single-server locks via cache
// Schedule::useCache('database');

// Apply shared config to everything in the group.
Schedule::timezone('America/Los_Angeles')->onOneServer()->group(function () {
    // --- Market & Economic Data ---
    Schedule::job(new UpdatePolygonQuotesJob)
        ->everyFifteenMinutes()
        ->between('06:00', '18:00')        // trading hours (local tz)
        ->withoutOverlapping()
        ->onSuccess(fn() => \Log::info('✅ UpdatePolygonQuotesJob ran at '.now()));

    Schedule::job(new UpdateFredBenchmarksJob)
        ->dailyAt('07:00')
        ->onSuccess(fn() => \Log::info('✅ UpdateFredBenchmarksJob ran at '.now()));

    // --- Portfolio Data (CSV imports) ---
    Schedule::command('portfolio:import-monitor', ['storage/app/portfolio_monitor.csv'])
        ->dailyAt('18:00')
        ->onSuccess(fn() => \Log::info('✅ portfolio:import-monitor ran at '.now()));

    Schedule::command('portfolio:import-snapshots', ['storage/app/portfolio_snapshot.csv'])
        ->dailyAt('18:05')
        ->onSuccess(fn() => \Log::info('✅ portfolio:import-snapshots ran at '.now()));

    // --- AI Suggestions ---
    Schedule::job(new RefreshAiSuggestionsJob)
        ->everyThirtyMinutes()
        ->withoutOverlapping()
        ->onSuccess(fn() => \Log::info('✅ RefreshAiSuggestionsJob ran at '.now()));

    // --- Housekeeping ---
    Schedule::command('model:prune', [
        '--model' => 'App\\Models\\AdviceLog',
        '--hours' => 720,     // 30 days
    ])->weekly()->onSuccess(fn() => \Log::info('✅ Pruned AdviceLog at '.now()));

    Schedule::command('model:prune', [
        '--model' => 'App\\Models\\AdviceTransaction',
        '--hours' => 2160,    // 90 days
    ])->monthly()->onSuccess(fn() => \Log::info('✅ Pruned AdviceTransaction at '.now()));
});
