<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AiSuggestor;
use App\Services\InsightPromptBuilder;
use App\Services\{
    AccountOverviewServiceInterface,
    IncomeForecastServiceInterface,
    BenchmarkServiceInterface,
    GoalServiceInterface
};
use App\Models\PortfolioMonitor;
use App\Models\AdviceLog;

class AdviceController extends Controller
{
    protected AccountOverviewServiceInterface $account;
    protected IncomeForecastServiceInterface $income;
    protected BenchmarkServiceInterface $benchmarks;
    protected GoalServiceInterface $goals;
    protected InsightPromptBuilder $builder;

    public function __construct(
        AccountOverviewServiceInterface $account,
        IncomeForecastServiceInterface $income,
        BenchmarkServiceInterface $benchmarks,
        GoalServiceInterface $goals,
        InsightPromptBuilder $builder
    ) {
        $this->account    = $account;
        $this->income     = $income;
        $this->benchmarks = $benchmarks;
        $this->goals      = $goals;
        $this->builder    = $builder;
    }

    public function suggest(Request $req, AiSuggestor $ai)
    {
        // --- 1) Build enriched AI summary ---
        $summary = $this->builder->build();

        // --- 2) Collect optional extra user goals ---
        $extraGoals = array_filter([
            $req->input('goal_1'),
            $req->input('goal_2'),
            $req->input('goal_3'),
        ]);

        // --- 3) Decide output mode ---
        $asJson = $req->boolean('json', true);

        // --- 4) Get AI suggestions ---
        $out = $ai->suggest($summary, $asJson);

        // --- 5) Save to advice_logs ---
        AdviceLog::create([
            'summary'     => $summary,
            'goals'       => $extraGoals,
            'suggestions' => $out,
        ]);

        // --- 6) Return to Blade view ---
        return view('advice.show', [
            'account'     => $this->account->getOverview(),
            'income'      => $this->income->forecastMonthlyIncome(),
            'positions'   => PortfolioMonitor::all()->map(fn($r) => [
                'symbol'         => $r->ticker,
                'value'          => $r->market_value,
                'yield'          => $r->dividend_yield,
                'monthly_income' => $r->monthly_income,
            ]),
            'bench'       => $this->benchmarks->getBenchmarks(),
            'goals'       => array_merge($this->goals->getGoals(), ['extra' => $extraGoals]),
            'suggestions' => $out,
        ]);
    }
}
