<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BrokerServiceInterface;
use App\Services\InsightPromptBuilder;
use App\Services\AiSuggestor;
use App\Models\AdviceLog;
use App\Models\PortfolioMonitor;

class AdviceController extends Controller
{
    public function suggest(
        Request $req,
        BrokerServiceInterface $broker,
        InsightPromptBuilder $builder,
        AiSuggestor $ai
    ) {
        $presets    = config('services.presets', []);
        $defaultKey = config('services.default', 'moderate');

        // --- 1) Load broker + portfolio data ---
        $acct      = cache()->remember('broker:acct', 60, fn() => $broker->accountOverview());
        $positions = cache()->remember('broker:pos', 60, fn() => $broker->positions());
        $cash = cache()->remember('broker:cash', 60, fn() => $broker->cash());
        // --- 2) Collect goals (✅ must be defined before use) ---
        $goals = array_filter([
            $req->input('goal_1'),
            $req->input('goal_2'),
            $req->input('goal_3'),
        ]);

        // --- 3) Build enriched summary ---
        $summary = $builder->build($acct, $positions, $goals);

        // --- 3a) Extract JSON for Blade ---
        $portfolioData = [];
        if (preg_match('/AI_DATA_JSON_START(.*?)AI_DATA_JSON_END/s', $summary, $m)) {
            $portfolioData = json_decode(trim($m[1]), true);
        }

        // --- 4) Output mode ---
        $asJson = $req->boolean('json', true);

        // --- 5) Get AI suggestions ---
        $out = $ai->suggest($summary, $asJson);

        // --- 6) Save log record ---
        AdviceLog::create([
            'summary'     => $summary,
            'acct'        => $acct,
            'positions'   => $positions,
            'cash'        => $cash,
            'goals'       => $goals,
            'suggestions' => $out,
        ]);

        // --- 7) Return view ---
        return view('advice.show', [
            'portfolioText' => $summary,
            'portfolio'     => $portfolioData,
            'suggestions'   => $out,
            'asJson'        => $asJson,
            'presets'       => $presets,
            'defaultKey'    => $defaultKey,
            'goals'         => $goals,     // ✅ now exists
            'account'       => $acct,
            'positions'     => $positions,
            'cash'          => $cash,
        ]);
    }
}
