<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PolygonService implements BrokerServiceInterface
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.polygon.base_url', 'https://api.polygon.io'), '/');
        $this->apiKey  = config('services.polygon.key');
    }

    public function accountOverview(): array
    {
        // Polygon doesn’t provide account info → simulate
        return [
            'equity' => 100000,
            'risk'   => 'simulated',
        ];
    }

    public function positions(): array
    {
        $symbols   = ['AAPL', 'TSLA']; // example watchlist
        $positions = [];

        foreach ($symbols as $sym) {
            $res = Http::get("{$this->baseUrl}/v2/aggs/ticker/{$sym}/prev", [
                'apiKey' => $this->apiKey,
            ]);

            if ($res->failed()) {
                $positions[] = [
                    'symbol'        => $sym,
                    'weight'        => 0,
                    'unrealized_pct'=> 0,
                    'last_price'    => null,
                ];
                continue;
            }

            $data = $res->json();

            $positions[] = [
                'symbol'        => $sym,
                'weight'        => rand(10, 50), // simulate %
                'unrealized_pct'=> rand(-10, 15), // simulate %
                'last_price'    => $data['results'][0]['c'] ?? null,
            ];
        }

        return $positions;
    }

    public function cash(): array
    {
        // Simulated for now
        return ['available' => 10000];
    }

    public function orders(): array
    {
        // Polygon doesn’t provide order management → simulate
        return [
            ['id' => 1, 'symbol' => 'AAPL', 'action' => 'BUY',  'qty' => 5, 'status' => 'Simulated'],
            ['id' => 2, 'symbol' => 'TSLA', 'action' => 'SELL', 'qty' => 2, 'status' => 'Simulated'],
        ];
    }

    public function quotes(array $symbols = []): array
    {
        $symbols = $symbols ?: ['AAPL', 'TSLA'];
        $quotes  = [];

        foreach ($symbols as $sym) {
            $res = Http::get("{$this->baseUrl}/v2/aggs/ticker/{$sym}/prev", [
                'apiKey' => $this->apiKey,
            ]);

            if ($res->failed()) {
                $quotes[$sym] = ['last' => null, 'change_pct' => null];
                continue;
            }

            $data = $res->json();
            $c    = $data['results'][0]['c'] ?? null;
            $o    = $data['results'][0]['o'] ?? null;

            $quotes[$sym] = [
                'last'       => $c,
                'change_pct' => ($c && $o) ? round(($c - $o) / $o * 100, 2) : null,
            ];
        }

        return $quotes;
    }
    protected function safeGet(string $url, array $params = []): ?array
{
    try {
        $res = Http::timeout(5)->get($url, array_merge($params, [
            'apiKey' => $this->apiKey,
        ]));

        if ($res->failed()) {
            return null;
        }

        return $res->json();
    } catch (\Throwable $e) {
        logger()->warning("Polygon API error: " . $e->getMessage());
        return null;
    }
}

}
