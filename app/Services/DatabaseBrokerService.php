<?php

namespace App\Services;

use App\Models\PortfolioMonitor;

class DatabaseBrokerService implements BrokerServiceInterface
{
    public function accountOverview(): array
    {
        // Equity = everything except CASH
        $equity = PortfolioMonitor::where('ticker', '!=', 'CASH')->sum('market_value');

        // Cash = just the CASH row
        $cash = PortfolioMonitor::where('ticker', 'CASH')->sum('market_value');

        // Income forecasts
        $monthlyIncome = PortfolioMonitor::sum('monthly_income');
        $annualIncome  = $monthlyIncome * 12;

        return [
            'equity'          => $equity,
            'cash'            => $cash,
            'buying_power'    => $cash,             // for now same as cash
            'portfolio_value' => $equity + $cash,   // total portfolio
            'monthly_income'  => $monthlyIncome,
            'annual_income'   => $annualIncome,
        ];
    }

    public function positions(): array
    {
        return PortfolioMonitor::all()->map(function ($row) {
            return [
                'symbol'         => $row->ticker,
                'shares'         => (float) $row->shares,
                'price'          => (float) $row->price,
                'value'          => (float) $row->market_value,
                'cost_basis'     => (float) $row->cost_basis,
                'dividend_yield' => (float) $row->dividend_yield,
                'monthly_income' => (float) $row->monthly_income,
            ];
        })->toArray();
    }

    public function cash(): float
    {
        return (float) PortfolioMonitor::where('ticker', 'CASH')->sum('market_value');
    }

    public function orders(): array
    {
        // No live orders yet — return an empty array
        return [];
    }

    public function quotes(array $symbols = []): array
    {
        if (empty($symbols)) {
            $symbols = PortfolioMonitor::pluck('ticker')->toArray();
        }

        return PortfolioMonitor::whereIn('ticker', $symbols)
            ->get()
            ->mapWithKeys(fn($row) => [
                $row->ticker => [
                    'price'          => (float) $row->price,
                    'dividend_yield' => (float) $row->dividend_yield,
                    'notes'          => $row->notes ?? null,
                ],
            ])
            ->toArray();
    }
}
