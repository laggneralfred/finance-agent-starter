<?php

namespace App\Services;

use App\Models\PortfolioMonitor;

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

        // --- Account summary ---
        $acctEquity = $acct['equity'] ?? 0;
        $acctCash   = $acct['cash'] ?? ($cash['available'] ?? 0);
        $risk       = $acct['risk'] ?? 'moderate';

        $lines[] = "Account summary:";
        $lines[] = "- Total equity: $" . number_format($acctEquity, 2);
        $lines[] = "- Cash available: $" . number_format($acctCash, 2);
        $lines[] = "- Risk profile: {$risk}";

        // --- Income forecast ---
        $monthlyIncome = PortfolioMonitor::sum('monthly_income');
        $annualIncome  = PortfolioMonitor::sum('annual_dividend');
        $lines[] = "- Monthly income forecast: $" . number_format($monthlyIncome, 0);
        $lines[] = "- Annual income forecast: $" . number_format($annualIncome, 0);

        // --- Benchmarks ---
        $bench = PortfolioMonitor::latest('date')->first();
        if ($bench) {
            $lines[] = "";
            $lines[] = "Benchmarks:";
            $lines[] = "- 3m Treasuries: " . number_format(($bench->treasury_3m ?? 0) * 100, 2) . "%";
            $lines[] = "- 10y Treasuries: " . number_format(($bench->treasury_10y ?? 0) * 100, 2) . "%";
            $lines[] = "- Fed Funds: " . number_format(($bench->fed_funds ?? 0) * 100, 2) . "%";
            $lines[] = "- Inflation: " . number_format(($bench->inflation ?? 0) * 100, 2) . "%";
        }

        // --- Merge DB + Live Quotes ---
        $tickers = PortfolioMonitor::pluck('ticker')->toArray();
        $quotes  = $this->polygon->quotes($tickers);

        $positionsTable = [];
        $lines[] = "";
        $lines[] = "Positions (symbol | shares | last price | market value | yield% | monthly income | daily change%):";

        foreach (PortfolioMonitor::all() as $row) {
            $sym    = $row->ticker;
            $shares = $row->shares ?? null;

            $last   = $quotes[$sym]['last'] ?? null;
            $change = $quotes[$sym]['change_pct'] ?? null;

            // Market value: live if shares+last, else DB
            $marketValue = ($shares && $last)
                ? $shares * $last
                : $row->market_value;

            // Format for text
            $lines[] = sprintf(
                "- %s | %s | $%s | $%s | %s | $%s | %s",
                $sym,
                $shares ? number_format($shares, 0) : "n/a",
                $last ? number_format($last, 2) : "n/a",
                number_format($marketValue, 0),
                number_format(($row->dividend_yield ?? 0) * 100, 2) . "%",
                number_format($row->monthly_income ?? 0, 0),
                $change !== null ? sprintf("%+.2f%%", $change) : "n/a"
            );

            // Structured JSON record
            $positionsTable[] = [
                'symbol'         => $sym,
                'shares'         => $shares,
                'last_price'     => $last,
                'market_value'   => $marketValue,
                'dividend_yield' => $row->dividend_yield,
                'monthly_income' => $row->monthly_income,
                'daily_change'   => $change,
            ];
        }

        // --- Goals ---
        if (!empty($goals)) {
            $lines[] = "";
            $lines[] = "Goals:";
            foreach ($goals as $g) {
                $lines[] = "- " . trim($g);
            }
        }

        // --- Append AI-friendly JSON ---
        $lines[] = "";
        $lines[] = "### Structured Data (JSON) ###";
        $lines[] = json_encode([
            'account' => [
                'equity'         => $acctEquity,
                'cash'           => $acctCash,
                'risk'           => $risk,
                'monthly_income' => $monthlyIncome,
                'annual_income'  => $annualIncome,
            ],
            'benchmarks' => $bench ? [
                'treasury_3m' => $bench->treasury_3m,
                'treasury_10y'=> $bench->treasury_10y,
                'fed_funds'   => $bench->fed_funds,
                'inflation'   => $bench->inflation,
            ] : [],
            'positions' => $positionsTable,
            'goals'     => $goals,
        ], JSON_PRETTY_PRINT);

        return implode("\n", $lines);
    }
}
