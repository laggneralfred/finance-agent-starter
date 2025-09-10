<?php

namespace App\Services;

use App\Models\PortfolioMonitor;

class DatabaseBenchmarkService implements BenchmarkServiceInterface
{
    public function getBenchmarks(): array
    {
        $row = PortfolioMonitor::latest('date')->first();

        return [
            'treasury_3m' => $row->treasury_3m ?? null,
            'treasury_10y' => $row->treasury_10y ?? null,
            'fed_funds' => $row->fed_funds ?? null,
            'inflation' => $row->inflation ?? null,
        ];
    }
}
