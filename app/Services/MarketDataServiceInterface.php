<?php

namespace App\Services;

interface MarketDataServiceInterface
{
    public function quote(string $symbol): array;
    public function treasuryRates(): array;
    public function inflation(): ?float;
}
