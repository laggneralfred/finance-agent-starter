<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class FredService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.stlouisfed.org/fred/series/observations';

    public function __construct()
    {
        $this->apiKey = config('services.fred.key');
    }

    public function latest(string $seriesId): ?float
    {
        $response = Http::get($this->baseUrl, [
            'series_id'  => $seriesId,
            'api_key'    => $this->apiKey,
            'file_type'  => 'json',
            'sort_order' => 'desc',
            'limit'      => 1,
        ]);

        if ($response->ok()) {
            $obs = $response->json('observations')[0] ?? null;
            return $obs ? (float) $obs['value'] : null;
        }

        return null;
    }

    public function valueAtDate(string $seriesId, Carbon $date): ?float
    {
        $response = Http::get($this->baseUrl, [
            'series_id' => $seriesId,
            'api_key'   => $this->apiKey,
            'file_type' => 'json',
            'observation_start' => $date->format('Y-m-d'),
            'observation_end'   => $date->format('Y-m-d'),
        ]);

        if ($response->ok()) {
            $obs = $response->json('observations')[0] ?? null;
            return $obs ? (float) $obs['value'] : null;
        }

        return null;
    }

    public function inflationYoY(): ?float
    {
        // CPI index
        $series = 'CPIAUCSL';

        $latest = $this->latest($series);
        $yearAgoDate = Carbon::now()->subYear();

        $yearAgo = $this->valueAtDate($series, $yearAgoDate);

        if ($latest && $yearAgo && $yearAgo > 0) {
            return (($latest - $yearAgo) / $yearAgo) * 100;
        }

        return null;
    }
}
