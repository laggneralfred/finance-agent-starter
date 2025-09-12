<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\{
    BrokerServiceInterface,
    BackupBrokerService,
    SchwabService,
    AlpacaService,
    PolygonService,
    DatabaseBrokerService,
    AccountOverviewServiceInterface,
    DatabaseAccountOverviewService,
    IncomeForecastServiceInterface,
    DatabaseIncomeForecastService,
    BenchmarkServiceInterface,
    DatabaseBenchmarkService,
    GoalServiceInterface,
    ConfigGoalService,
};

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // --- Broker binding (safe version) ---
        $this->app->bind(BrokerServiceInterface::class, function () {
            try {
                return match (config('services.broker')) {
                    'schwab'   => new SchwabService(),
                    'alpaca'   => new AlpacaService(),
                    'polygon'  => new PolygonService(),
                    'database' => new DatabaseBrokerService(),
                    default    => new BackupBrokerService(),
                };
            } catch (\Throwable $e) {
                logger()->error("Broker binding failed: " . $e->getMessage());
                return new BackupBrokerService();
            }
        });

        // --- Database-based services ---
        $this->app->bind(AccountOverviewServiceInterface::class, DatabaseAccountOverviewService::class);
        $this->app->bind(IncomeForecastServiceInterface::class, DatabaseIncomeForecastService::class);
        $this->app->bind(BenchmarkServiceInterface::class, DatabaseBenchmarkService::class);
        $this->app->bind(GoalServiceInterface::class, ConfigGoalService::class);
        // --- FRED Service binding ---
        $this->app->singleton(\App\Services\FredService::class, function ($app) {
            return new \App\Services\FredService(config('services.fred.key'));
        });

        // --- Optional: Safe binding for PolygonService directly ---
        $this->app->bind(PolygonService::class, function () {
            try {
                return new PolygonService();
            } catch (\Throwable $e) {
                logger()->warning("PolygonService unavailable: " . $e->getMessage());
                return new BackupBrokerService(); // fallback so app won’t crash
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
