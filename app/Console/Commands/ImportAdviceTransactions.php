<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AdviceTransaction;
use League\Csv\Reader;
use League\Csv\Statement;

class ImportAdviceTransactions extends Command
{
    protected $signature = 'portfolio:import-advice {file : Path to the CSV file}';
    protected $description = 'Import executed advice transactions from CSV into the advice_transactions table';

    public function handle()
    {
        $file = $this->argument('file');

        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return Command::FAILURE;
        }

        $csv = Reader::createFromPath($file, 'r');
        $csv->setHeaderOffset(0);

        $records = (new Statement())->process($csv);

        foreach ($records as $record) {
            AdviceTransaction::create([
                'date'         => $record['Date'],
                'action'       => $record['Action'],
                'from_asset'   => $record['From'],
                'to_asset'     => $record['To'],
                'amount'       => $record['Amount'],
                'time_horizon' => $record['TimeHorizon'],
                'notes'        => $record['Notes'],
            ]);
        }

        $this->info("Imported " . count($records) . " advice transactions from {$file}");

        return Command::SUCCESS;
    }
}
