<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PortfolioMonitor;
use League\Csv\Reader;
use League\Csv\Statement;

class ImportPortfolioMonitor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Example:
     * php artisan portfolio:import-monitor storage/app/portfolio_monitor.csv
     */
    protected $signature = 'portfolio:import-monitor {file : Path to the CSV file}';

    /**
     * The console command description.
     */
    protected $description = 'Import an enriched portfolio monitor CSV into the portfolio_monitor table';

    public function handle()
    {
        $file = $this->argument('file');

        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return Command::FAILURE;
        }

        // Load CSV
        $csv = Reader::createFromPath($file, 'r');
        $csv->setHeaderOffset(0);

        $records = (new Statement())->process($csv);

        foreach ($records as $record) {
            PortfolioMonitor::create([
                'date'            => $record['date'],
                'ticker'          => $record['ticker'],
                'shares'          => $record['shares'] ?: null,
                'price'           => $record['price'] ?: null,
                'market_value'    => $record['market_value'] ?: null,
                'dividend_yield'  => $record['dividend_yield'] ?: null,
                'annual_dividend' => $record['annual_dividend'] ?: null,
                'monthly_income'  => $record['monthly_income'] ?: null,
                'treasury_3m'     => $record['treasury_3m'] ?: null,
                'treasury_10y'    => $record['treasury_10y'] ?: null,
                'fed_funds'       => $record['fed_funds'] ?: null,
                'inflation'       => $record['inflation'] ?: null,
                'notes'           => $record['notes'] ?? null,
            ]);
        }

        $this->info("Imported " . count($records) . " portfolio monitor rows from {$file}");

        return Command::SUCCESS;
    }
}
