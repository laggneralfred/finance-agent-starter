<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AccountOverviewService
{
    public function getOverview(): array
    {
        $equity   = DB::table('portfolio_monitor')->sum('market_value');
        $cash     = DB::table('portfolio_monitor')
                        ->where('ticker', 'CASH')
                        ->value('market_value');
        $monthly  = DB::table('portfolio_monitor')->sum('monthly_income');
        $annual   = $monthly * 12;

        return [
            'equity'   => $equity,
            'cash'     => $cash,
            'monthly'  => $monthly,
            'annual'   => $annual,
        ];
    }
}
