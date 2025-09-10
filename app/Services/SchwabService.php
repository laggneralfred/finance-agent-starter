<?php

namespace App\Services;

class SchwabService implements BrokerServiceInterface
{
    public function accountOverview(): array
    {
        // TODO: Connect to Schwab API
        return ['equity' => 0, 'risk' => 'unknown'];
    }

    public function positions(): array { return []; }
    public function cash(): array { return ['available' => 0]; }
    public function orders(): array { return []; }
    public function quotes(array $symbols = []): array { return []; }
}
