<?php

namespace App\Services;

use App\Models\PortfolioSnapshot;
use App\Models\PortfolioMonitor;

class DatabaseBrokerService implements BrokerServiceInterface
{
    public function accountOverview(): array
    {
        $equity = PortfolioSnapshot::sum('market_value');
        $cash   = PortfolioSnapshot::where('ticker', 'CASH')->sum('market_value');

        return [
            'equity'          => $equity,
            'cash'            => $cash,
            'buying_power'    => $equity,
            'portfolio_value' => $equity,
        ];
    }

    public function positions(): array
    {
        return PortfolioSnapshot::all()->map(function ($row) {
            return [
                'symbol'     => $row->ticker,
                'shares'     => $row->shares,
                'price'      => $row->price,
                'value'      => $row->market_value,
                'cost_basis' => $row->cost_basis,
            ];
        })->toArray();
    }

    public function cash(): array
    {
        return [
            'cash' => PortfolioSnapshot::where('ticker', 'CASH')->sum('market_value'),
        ];
    }

    public function orders(): array
    {
        // You don’t have live orders yet — return an empty array or a placeholder
        return [];
    }

    public function quotes(array $symbols = []): array
    {
        // For now, return last known prices from PortfolioMonitor (if available)
        if (empty($symbols)) {
            $symbols = PortfolioSnapshot::pluck('ticker')->toArray();
        }

        return PortfolioMonitor::whereIn('ticker', $symbols)
            ->get()
            ->mapWithKeys(fn($row) => [
                $row->ticker => [
                    'price'          => $row->price,
                    'dividend_yield' => $row->dividend_yield,
                    'notes'          => $row->notes,
                ],
            ])
            ->toArray();
    }
}
