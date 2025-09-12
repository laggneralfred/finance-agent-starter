<?php

namespace App\Http\Controllers;

use App\Services\PolygonService;
use App\Services\FredService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportsController extends Controller
{
    protected PolygonService $polygon;
    protected FredService $fred;

    public function __construct(PolygonService $polygon, FredService $fred)
    {
        $this->polygon = $polygon;
        $this->fred    = $fred;
    }

    public function index(Request $request)
    {
        $tickers = ['AAPL', 'MSFT', 'SCHD', 'VNQ', 'VYM'];

        $today       = Carbon::now()->format('Y-m-d');
        $twoWeeksAgo = Carbon::now()->subDays(14)->format('Y-m-d');

        $history   = [];
        $dividends = [];

        foreach ($tickers as $ticker) {
            $raw = $this->polygon->dailyAggregates($ticker, $twoWeeksAgo, $today);

            $valid = collect($raw)
                ->filter(fn($day) => !empty($day['c']) && $day['v'] > 0)
                ->sortBy('t')
                ->values();

            // last 7 valid trading days
            $history[$ticker] = $valid->slice(-7)->values()->all();

            $dividends[$ticker] = $this->polygon->dividends($ticker);
        }

        $benchmarks = [
            'treasury_3m'  => $this->fred->latest('DTB3'),
            'treasury_10y' => $this->fred->latest('DGS10'),
            'fed_funds'    => $this->fred->latest('DFF'),
            'inflation'    => $this->fred->inflationYoY(),
        ];

        return view('reports.index', [
            'history'    => $history,
            'dividends'  => $dividends,
            'benchmarks' => $benchmarks,
        ]);
    }
}
