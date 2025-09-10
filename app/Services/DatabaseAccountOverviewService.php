<?php

namespace App\Services;

use App\Models\PortfolioSnapshot;

class DatabaseAccountOverviewService implements AccountOverviewServiceInterface
{
    public function getOverview(): array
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
}
