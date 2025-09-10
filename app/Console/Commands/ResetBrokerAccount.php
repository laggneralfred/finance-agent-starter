<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BrokerServiceInterface;

class ResetBrokerAccount extends Command
{
    protected $signature = 'broker:reset {--force : Skip confirmation prompt}';
    protected $description = 'Cancel all orders, close all positions, and return account summary';

    public function handle(BrokerServiceInterface $broker)
    {
        // Ask for confirmation unless --force is used
        if (!$this->option('force')) {
            if (!$this->confirm('⚠️  This will cancel ALL orders and close ALL positions. Continue?')) {
                $this->warn("Operation aborted.");
                return Command::SUCCESS;
            }
        }

        $this->info('Resetting account...');

        // 1) Cancel all orders
        $canceledOrders = $broker->cancelAllOrders();
        $orders = $canceledOrders['orders'] ?? [];

        $this->line("\nCanceled Orders:");
        if (empty($orders)) {
            $this->warn("No open orders.");
        } else {
            $this->table(
                ['ID', 'Symbol', 'Status'],
                array_map(fn($o) => [
                    $o['id'] ?? '-',
                    $o['symbol'] ?? '-',
                    $o['status'] ?? '-',
                ], $orders)
            );
        }

        // 2) Close all positions
        $closedPositions = $broker->closeAllPositions();

        $this->line("\nClosed Positions:");
        if (empty($closedPositions)) {
            $this->warn("No open positions.");
        } else {
            $this->table(
                ['Symbol', 'Qty', 'Side', 'Status'],
                array_map(fn($p) => [
                    $p['symbol'] ?? '-',
                    $p['qty'] ?? '-',
                    $p['side'] ?? '-',
                    $p['status'] ?? '-',
                ], $closedPositions)
            );
        }

        // 3) Account summary
        $summary = $broker->accountOverview();

        $this->line("\nAccount Summary:");
        $this->table(
            ['Equity', 'Cash', 'Buying Power', 'Portfolio Value'],
            [[
                $summary['equity'] ?? '-',
                $summary['cash'] ?? '-',
                $summary['buying_power'] ?? '-',
                $summary['portfolio_value'] ?? '-',
            ]]
        );

        $this->info("\n✅ Broker account reset complete!");
    }
}
