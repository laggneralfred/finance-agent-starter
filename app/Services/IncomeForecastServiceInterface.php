<?php

namespace App\Services;

interface IncomeForecastServiceInterface
{
    public function forecastMonthlyIncome(): array;
}
