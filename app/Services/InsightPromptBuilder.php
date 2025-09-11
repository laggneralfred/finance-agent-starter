<?php

namespace App\Services;

use App\Models\PortfolioMonitor;
use App\Models\AdviceTransaction;

class InsightPromptBuilder
{
    protected PolygonService $polygon;

    public function __construct(PolygonService $polygon)
    {
        $this->polygon = $polygon;
    }

    public function build(array $acct = [], array $positions = [], array $cash = [], array $goals = []): string
    {
        $lines = [];
        $json  = [
            'account'      => [],
            'positions'    => [],
            'benchmarks'   => [],
            'goals'        => $goals,
            'transactions' => [],
        ];

        // --- Pull latest snapshot only ---
        $latestDate = PortfolioMonitor::max('date');
        $rows       = PortfolioMonitor::where('date', $latestDate)->get();

        // --- Live quotes ---
        $symbols = $rows->pluck('ticker')->toArray();
        $quotes  = $this->polygon->quotes($symbols);

        // --- Recalculate equity ---
        $totalEquity = 0;
        $cashValue   = $cash['available']
            ?? $rows->where('ticker', 'CASH')->sum('market_value');

        $positionsOut = [];
        foreach ($rows as $row) {
            $price  = $quotes[$row->ticker]['last'] ?? $row->price;
            $change = $quotes[$row->ticker]['change_pct'] ?? null;

            $marketValue = $row->shares ? ($row->shares * $price) : $row->market_value;
            $totalEquity += $marketValue;

            $positionsOut[] = [
                'symbol' => $row->ticker,
                'shares' => $row->shares,
                'price'  => $price,
                'value'  => $marketValue,
                'yield'  => $row->dividend_yield,
                'income' => $row->monthly_income,
                'change' => $change,
            ];
        }

        $totalEquity += $cashValue;

        // --- Income forecast ---
        $monthlyIncome = $rows->sum('monthly_income');
        $annualIncome  = $rows->sum('annual_dividend');

        // --- Account summary ---
        $lines[] = "Account summary:";
        $lines[] = "- Total equity: $" . number_format($totalEquity, 2);
        $lines[] = "- Cash available: $" . number_format($cashValue, 2);
        $lines[] = "- Risk profile: " . ($acct['risk'] ?? 'moderate');
        $lines[] = "- Monthly income forecast: $" . number_format($monthlyIncome, 0) . " (target: 1500–1600)";
        $lines[] = "- Annual income forecast: $" . number_format($annualIncome, 0);

        $json['account'] = [
            'equity'         => $totalEquity,
            'cash'           => $cashValue,
            'monthly_income' => $monthlyIncome,
            'annual_income'  => $annualIncome,
            'risk'           => $acct['risk'] ?? 'moderate',
        ];

        // --- Benchmarks (take from one row of latest date) ---
        if ($bench = $rows->first()) {
            $lines[] = "";
            $lines[] = "Benchmarks:";
            $lines[] = "- 3m Treasuries: " . number_format(($bench->treasury_3m ?? 0) * 100, 2) . "%";
            $lines[] = "- 10y Treasuries: " . number_format(($bench->treasury_10y ?? 0) * 100, 2) . "%";
            $lines[] = "- Fed Funds: " . number_format(($bench->fed_funds ?? 0) * 100, 2) . "%";
            $lines[] = "- Inflation: " . number_format(($bench->inflation ?? 0) * 100, 2) . "%";

            $json['benchmarks'] = [
                'treasury_3m' => $bench->treasury_3m,
                'treasury_10y'=> $bench->treasury_10y,
                'fed_funds'   => $bench->fed_funds,
                'inflation'   => $bench->inflation,
            ];
        }

        // --- Positions ---
        $lines[] = "";
        $lines[] = "Positions (symbol | shares | last price | value | yield% | income | daily change%):";
        foreach ($positionsOut as $p) {
            $lines[] = sprintf(
                "- %s | %s | $%s | $%s | %.1f%% | $%s | %s%%",
                $p['symbol'],
                $p['shares'] ?? 'n/a',
                number_format($p['price'], 2),
                number_format($p['value'], 0),
                ($p['yield'] ?? 0) * 100,
                number_format($p['income'] ?? 0, 0),
                $p['change'] ?? 'n/a'
            );
        }
        $json['positions'] = $positionsOut;

        // --- Goals ---
        if (!empty($goals)) {
            $lines[] = "";
            $lines[] = "Goals:";
            foreach ($goals as $g) {
                $lines[] = "- " . trim($g);
            }
        }

        // --- Advice Transactions (last 5) ---
        $recentTx = AdviceTransaction::latest('date')->take(5)->get();
        if ($recentTx->count() > 0) {
            $lines[] = "";
            $lines[] = "Recent Executed Advice Transactions:";
            foreach ($recentTx as $tx) {
                $lines[] = sprintf(
                    "- [%s] %s: %s → %s | $%s | %s (%s)",
                    $tx->date,
                    $tx->action,
                    $tx->from_asset ?? 'n/a',
                    $tx->to_asset ?? 'n/a',
                    number_format($tx->amount ?? 0, 0),
                    $tx->time_horizon ?? 'n/a',
                    $tx->notes ?? ''
                );
                $json['transactions'][] = [
                    'date'         => $tx->date,
                    'action'       => $tx->action,
                    'from_asset'   => $tx->from_asset,
                    'to_asset'     => $tx->to_asset,
                    'amount'       => $tx->amount,
                    'time_horizon' => $tx->time_horizon,
                    'notes'        => $tx->notes,
                ];
            }
        }

        // --- Attach JSON ---
        $lines[] = "";
        $lines[] = "AI_DATA_JSON_START";
        $lines[] = json_encode($json, JSON_PRETTY_PRINT);
        $lines[] = "AI_DATA_JSON_END";

        return implode("\n", $lines);
    }
}
