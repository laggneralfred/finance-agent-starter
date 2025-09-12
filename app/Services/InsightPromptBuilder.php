<?php

namespace App\Services;

use App\Models\AdviceTransaction;

class InsightPromptBuilder
{
    protected PolygonService $polygon;
    protected FredService $fred;

    public function __construct(PolygonService $polygon, FredService $fred)
    {
        $this->polygon = $polygon;
        $this->fred    = $fred;
    }

    public function build(array $acct = [], array $positions = [], array $goals = []): string
    {
        $lines = [];

        // ---- 1) Normalize and de-duplicate positions (single source of truth) ----
        $bySymbol = [];
        foreach ($positions as $raw) {
            $sym = strtoupper((string)($raw['symbol'] ?? $raw['ticker'] ?? ''));
            if ($sym === '') {
                continue;
            }

            $shares = isset($raw['shares']) ? (float)$raw['shares'] : null;
            $price  = isset($raw['price'])  ? (float)$raw['price']  : 0.0;

            // Prefer explicit 'value'; otherwise compute from shares * price
            $value = isset($raw['value'])
                ? (float)$raw['value']
                : (($shares !== null) ? $shares * $price : 0.0);

            $yield  = isset($raw['yield']) ? (float)$raw['yield']
                     : (isset($raw['dividend_yield']) ? (float)$raw['dividend_yield'] : 0.0);

            $income = isset($raw['income']) ? (float)$raw['income']
                     : (isset($raw['monthly_income']) ? (float)$raw['monthly_income'] : 0.0);

            $bySymbol[$sym] = [
                'symbol' => $sym,
                'shares' => $shares,
                'price'  => $price,
                'value'  => $value,
                'yield'  => $yield,
                'income' => $income,
                'change' => null,
            ];
        }

        // ---- 2) Live quotes (best-effort) ----
        $quotes = [];
        try {
            $symbols = array_keys($bySymbol);
            if (!empty($symbols)) {
                $quotes = $this->polygon->quotes($symbols) ?? [];
            }
        } catch (\Throwable $e) {
            $quotes = [];
        }

        foreach ($bySymbol as $sym => &$p) {
            if (isset($quotes[$sym]['price'])) {
                $p['price'] = (float)$quotes[$sym]['price'];
                if ($p['shares'] !== null) {
                    $p['value'] = $p['shares'] * $p['price'];
                }
            }
            if (isset($quotes[$sym]['change_pct'])) {
                $p['change'] = (float)$quotes[$sym]['change_pct'];
            }
        }
        unset($p);

        $positionsOut = array_values($bySymbol);

        // ---- 3) Recompute account totals from positions (avoid stale $acct) ----
        $portfolioValue = array_sum(array_map(fn($x) => (float)$x['value'], $positionsOut));
        $cashValue      = isset($bySymbol['CASH']) ? (float)$bySymbol['CASH']['value'] : (float)($acct['cash'] ?? 0);
        $monthlyIncome  = array_sum(array_map(fn($x) => (float)$x['income'], $positionsOut));
        $annualIncome   = (float)($acct['annual_income'] ?? 0);
        if ($annualIncome <= 0 && $monthlyIncome > 0) {
            $annualIncome = $monthlyIncome * 12;
        }

        $risk = $acct['risk'] ?? 'moderate';

        // ---- 4) Build lines & JSON scaffold ----
        $json = [
            'account'      => [
                'equity'         => $portfolioValue, // show full portfolio value as "Total Equity"
                'cash'           => $cashValue,
                'monthly_income' => $monthlyIncome,
                'annual_income'  => $annualIncome,
                'portfolio_value'=> $portfolioValue,
                'risk'           => $risk,
            ],
            'positions'    => $positionsOut,
            'benchmarks'   => [],
            'goals'        => $goals,
            'transactions' => [],
        ];

        // Account summary (after we computed clean totals)
        $lines[] = "Account summary:";
        $lines[] = "- Total equity: $" . number_format($portfolioValue, 2);
        $lines[] = "- Cash available: $" . number_format($cashValue, 2);
        $lines[] = "- Risk profile: " . $risk;
        $lines[] = "- Monthly income forecast: $" . number_format($monthlyIncome, 0) . " (target: 1500–1600)";
        $lines[] = "- Annual income forecast: $" . number_format($annualIncome, 0);

        // Positions (for the prose section)
        $lines[] = "";
        $lines[] = "Positions (symbol | shares | last price | value | yield% | income | daily change%):";
        foreach ($positionsOut as $p) {
            $lines[] = sprintf(
                "- %s | %s | $%s | $%s | %.1f%% | $%s | %s",
                $p['symbol'],
                $p['shares'] ?? 'n/a',
                number_format((float)$p['price'], 2),
                number_format((float)$p['value'], 0),
                ((float)$p['yield']) * 100,
                number_format((float)$p['income'], 0),
                isset($p['change']) ? (number_format((float)$p['change'], 2) . '%') : 'n/a'
            );
        }

        // ---- 5) Benchmarks (FRED) ----
        try {
            $treasury3m  = $this->fred->latest('DTB3');
            $treasury10y = $this->fred->latest('DGS10');
            $fedFunds    = $this->fred->latest('DFF');

            // CPI YoY (best-effort)
            $cpiLatest  = $this->fred->latest('CPIAUCSL');
            $cpiYearAgo = $this->fred->latest('CPIAUCSL', now()->subYear()->toDateString());
            $inflation  = ($cpiLatest && $cpiYearAgo) ? (($cpiLatest - $cpiYearAgo) / $cpiYearAgo) * 100 : null;
        } catch (\Throwable $e) {
            $treasury3m = $treasury10y = $fedFunds = $inflation = null;
        }

        $lines[] = "";
        $lines[] = "Benchmarks:";
        $lines[] = "- 3m Treasuries: " . number_format((float)($treasury3m ?? 0), 2) . "%";
        $lines[] = "- 10y Treasuries: " . number_format((float)($treasury10y ?? 0), 2) . "%";
        $lines[] = "- Fed Funds: " . number_format((float)($fedFunds ?? 0), 2) . "%";
        $lines[] = "- Inflation (YoY): " . number_format((float)($inflation ?? 0), 2) . "%";

        $json['benchmarks'] = [
            'treasury_3m'  => $treasury3m !== null ? (float)$treasury3m  : null,
            'treasury_10y' => $treasury10y !== null ? (float)$treasury10y : null,
            'fed_funds'    => $fedFunds    !== null ? (float)$fedFunds    : null,
            'inflation'    => $inflation   !== null ? (float)$inflation   : null,
        ];

        // ---- 6) Goals ----
        if (!empty($goals)) {
            $lines[] = "";
            $lines[] = "Goals:";
            foreach ($goals as $g) {
                $lines[] = "- " . trim((string)$g);
            }
        }

        // ---- 7) Recent Advice Transactions ----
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
                    number_format((float)($tx->amount ?? 0), 0),
                    $tx->time_horizon ?? 'n/a',
                    $tx->notes ?? ''
                );
                $json['transactions'][] = [
                    'date'         => $tx->date,
                    'action'       => $tx->action,
                    'from_asset'   => $tx->from_asset,
                    'to_asset'     => $tx->to_asset,
                    'amount'       => $tx->amount !== null ? (float)$tx->amount : null,
                    'time_horizon' => $tx->time_horizon,
                    'notes'        => $tx->notes,
                ];
            }
        }

        // ---- 8) Attach JSON payload ----
        $lines[] = "";
        $lines[] = "AI_DATA_JSON_START";
        $lines[] = json_encode($json, JSON_PRETTY_PRINT);
        $lines[] = "AI_DATA_JSON_END";

        return implode("\n", $lines);
    }
}
