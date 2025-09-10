<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PortfolioSnapshot;
use League\Csv\Reader;
use League\Csv\Statement;
use Carbon\Carbon;

class ImportPortfolioSnapshots extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Example usage: php artisan portfolio:import-snapshots storage/app/portfolio_snapshot.csv
     */
    protected $signature = 'portfolio:import-snapshots {file : Path to the CSV file}';

    /**
     * The console command description.
     */
    protected $description = 'Import a Schwab-style portfolio snapshot CSV into the portfolio_snapshots table';

    public function handle()
    {
        $file = $this->argument('file');

        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return Command::FAILURE;
        }

        // Load CSV
        $csv = Reader::createFromPath($file, 'r');
        $csv->setHeaderOffset(0); // First row = headers

        $records = (new Statement())->process($csv);

        $snapshotDate = Carbon::today()->toDateString();

        foreach ($records as $record) {
            PortfolioSnapshot::create([
                'snapshot_date' => $snapshotDate,
                'ticker'        => $record['ticker'],
                'shares'        => $record['shares'] ?: null,
                'cost_basis'    => $record['cost_basis'] ?: null,
                'price'         => $record['price'] ?: null,
                'market_value'  => $record['market_value'] ?: null,
            ]);
        }

        $this->info("Imported " . count($records) . " portfolio rows from {$file}");

        return Command::SUCCESS;
    }
}
