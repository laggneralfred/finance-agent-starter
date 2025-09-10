<?php

namespace App\Services;

interface BrokerServiceInterface
{
    public function accountOverview(): array;

    public function positions(): array;

    public function cash(): array;

    public function orders(): array;

    public function quotes(array $symbols = []): array;
}
