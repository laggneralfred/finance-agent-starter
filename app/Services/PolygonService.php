<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Support\SafeApi;

class PolygonService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey  = config('services.polygon.key');
        $this->baseUrl = rtrim(config('services.polygon.base_url', 'https://api.polygon.io'), '/');
    }

    /**
     * Single-symbol quote (wrapper around quotes()).
     */
    public function quote(string $symbol): array
    {
        $all = $this->quotes([$symbol]);
        return $all[$symbol] ?? [];
    }

    /**
     * Fetch last NBBO quotes for multiple symbols (⚠️ requires higher plan, free tier returns 403).
     */
    public function quotes(array $symbols): array
    {
        return SafeApi::call(function () use ($symbols) {
            $results = [];

            foreach ($symbols as $symbol) {
                $resp = Http::get("{$this->baseUrl}/v2/last/nbbo/{$symbol}", [
                    'apiKey' => $this->apiKey,
                ]);

                if ($resp->status() === 403) {
                    // Free tier: return empty instead of crashing
                    $results[$symbol] = [];
                    continue;
                }

                $resp->throw();
                $json = $resp->json();
                $results[$symbol] = [
                    'last'       => data_get($json, 'results.P', null),
                    'change_pct' => data_get($json, 'results.changePercent', null),
                ];
            }

            return $results;
        }, [], 'Polygon Quotes');
    }

    /**
     * Fetch daily OHLCV aggregates (works on free tier).
     */
    public function dailyAggregates(string $symbol, string $from, string $to): array
    {
        return SafeApi::call(function () use ($symbol, $from, $to) {
            $resp = Http::get("{$this->baseUrl}/v2/aggs/ticker/{$symbol}/range/1/day/{$from}/{$to}", [
                'apiKey' => $this->apiKey,
            ])->throw();

            return $resp->json('results') ?? [];
        }, [], "Polygon dailyAggregates {$symbol}");
    }

    /**
     * Recent dividends (works on free tier).
     */
    public function dividends(string $symbol): array
    {
        return SafeApi::call(function () use ($symbol) {
            $resp = Http::get("{$this->baseUrl}/v3/reference/dividends", [
                'apiKey' => $this->apiKey,
                'ticker' => $symbol,
                'limit'  => 5,
            ])->throw();

            return $resp->json('results') ?? [];
        }, [], "Polygon dividends {$symbol}");
    }
}
