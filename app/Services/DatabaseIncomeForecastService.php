<?php

namespace App\Services;

use App\Models\PortfolioMonitor;

class DatabaseIncomeForecastService implements IncomeForecastServiceInterface
{
    public function forecastMonthlyIncome(): array
    {
        $monthly = PortfolioMonitor::sum('monthly_income');
        $annual  = PortfolioMonitor::sum('annual_dividend');

        return [
            'monthly_income' => $monthly,
            'annual_income'  => $annual,
        ];
    }
}
