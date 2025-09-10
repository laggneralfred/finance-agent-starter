<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AlpacaService implements BrokerServiceInterface
{
    protected string $baseUrl;
    protected string $key;
    protected string $secret;

    public function __construct()
    {
        $this->baseUrl = config('services.alpaca.base_url');
        $this->key     = config('services.alpaca.key');
        $this->secret  = config('services.alpaca.secret');
    }

    protected function client()
    {
        return Http::withHeaders([
            'APCA-API-KEY-ID'     => $this->key,
            'APCA-API-SECRET-KEY' => $this->secret,
        ]);
    }

    public function accountOverview(): array
    {
        return $this->client()->get("{$this->baseUrl}/v2/account")->json() ?? [];
    }

    public function positions(): array
    {
        return $this->client()->get("{$this->baseUrl}/v2/positions")->json() ?? [];
    }

    public function cash(): array
    {
        $account = $this->accountOverview();
        return ['available' => $account['cash'] ?? 0];
    }

    public function orders(): array
    {
        return $this->client()->get("{$this->baseUrl}/v2/orders")->json() ?? [];
    }

    public function quotes(array $symbols = []): array
    {
        $quotes = [];
        foreach ($symbols as $sym) {
            $res = $this->client()->get("https://data.alpaca.markets/v2/stocks/{$sym}/quotes/latest");
            $json = $res->json();
            $quotes[$sym] = $json['quote'] ?? null;
        }
        return $quotes;
    }

    public function placeOrder(string $symbol, int $qty, string $side = 'buy'): array
    {
        // 1. Submit order
        $order = $this->client()->post("{$this->baseUrl}/v2/orders", [
            'symbol'        => $symbol,
            'qty'           => $qty,
            'side'          => $side,
            'type'          => 'market',
            'time_in_force' => 'day',
        ])->json();

        // 2. Poll for fill status (optional)
        $tries = 0;
        while (($order['status'] ?? '') !== 'filled' && $tries < 10) {
            sleep(1);
            $order = $this->client()->get("{$this->baseUrl}/v2/orders/{$order['id']}")->json();
            $tries++;
        }

        return $order;
    }

    public function getPosition(string $symbol): ?array
    {
        $response = $this->client()->get("{$this->baseUrl}/v2/positions/{$symbol}");

        if ($response->failed()) {
            return null;
        }

        return $response->json();
    }
   public function cancelOrder(string $id): array
{
    $response = $this->client()->delete("{$this->baseUrl}/v2/orders/{$id}");

    if ($response->noContent()) {
        return ['status' => 'canceled', 'id' => $id];
    }

    if ($response->failed()) {
        return [
            'error'  => true,
            'status' => $response->status(),
            'body'   => $response->json(),
        ];
    }

    return $response->json() ?? ['status' => 'unknown'];
}
public function cancelAllOrders(): array
{
    $response = $this->client()->delete("{$this->baseUrl}/v2/orders");

    if ($response->failed()) {
        return [
            'status'  => 'error',
            'message' => $response->json('message') ?? 'Failed to cancel all orders',
        ];
    }

    // Alpaca returns an array of canceled orders
    $orders = $response->json();

    return [
        'status' => 'canceled_all',
        'count'  => is_array($orders) ? count($orders) : 0,
        'orders' => $orders ?? [],
    ];
}
public function closePosition(string $symbol): array
{
    $response = $this->client()->delete("{$this->baseUrl}/v2/positions/{$symbol}");

    if ($response->failed()) {
        return [
            'status'  => 'error',
            'message' => $response->json('message') ?? 'Failed to close position',
        ];
    }

    return $response->json();
}
public function closeAllPositions(): array
{
    $response = $this->client()->delete("{$this->baseUrl}/v2/positions");

    if ($response->failed()) {
        return [
            'status'  => 'error',
            'message' => $response->json('message') ?? 'Failed to close all positions',
        ];
    }

    return $response->json();
}
public function resetAccount(): array
{
    $results = [];

    // 1. Cancel all open orders
    $cancelOrders = $this->cancelAllOrders();
    $results['orders_canceled'] = $cancelOrders;

    // 2. Close all positions
    $closePositions = $this->client()->delete("{$this->baseUrl}/v2/positions");
    $results['positions_closed'] = $closePositions->json() ?? [];

    // 3. Return updated account overview
    $results['account'] = $this->accountOverview();

    return $results;
}

}
