<?php

namespace App\Services;

class BackupBrokerService implements BrokerServiceInterface
{
    public function accountOverview(): array
    {
        return [
            'equity' => 250000,
            'risk'   => 'moderate',
        ];
    }

    public function positions(): array
    {
        return [
            ['symbol' => 'AAPL', 'weight' => 15.0, 'unrealized_pct' => 12.5],
            ['symbol' => 'VOO',  'weight' => 40.0, 'unrealized_pct' => 7.2],
            ['symbol' => 'BND',  'weight' => 25.0, 'unrealized_pct' => 3.1],
            ['symbol' => 'TSLA', 'weight' => 10.0, 'unrealized_pct' => -5.0],
        ];
    }

    public function cash(): array
    {
        return ['available' => 50000];
    }

    public function orders(): array
    {
        return [
            ['id' => 1, 'symbol' => 'AAPL', 'action' => 'BUY', 'qty' => 10, 'status' => 'Filled'],
            ['id' => 2, 'symbol' => 'VOO',  'action' => 'SELL', 'qty' => 5,  'status' => 'Pending'],
        ];
    }

    public function quotes(array $symbols = []): array
    {
        $quotes = [
            'AAPL' => ['last' => 182.50, 'change_pct' => 0.8],
            'VOO'  => ['last' => 420.10, 'change_pct' => -0.4],
            'BND'  => ['last' => 74.25,  'change_pct' => 0.1],
            'TSLA' => ['last' => 255.30, 'change_pct' => -2.5],
        ];

        return empty($symbols)
            ? $quotes
            : array_intersect_key($quotes, array_flip($symbols));
    }
}
