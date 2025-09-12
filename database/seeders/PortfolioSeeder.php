<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Clear old rows so values don't stack
        DB::table('portfolio_monitor')->truncate();

        // ✅ Insert fresh snapshot
        DB::table('portfolio_monitor')->insert([
            [
                'ticker'         => 'SCHD',
                'shares'         => 1200,
                'cost_basis'     => 68.50,
                'price'          => 78.40,
                'market_value'   => 94080,
                'dividend_yield' => 0.036,
                'monthly_income' => 282,
            ],
            [
                'ticker'         => 'BND',
                'shares'         => 1500,
                'cost_basis'     => 74.00,
                'price'          => 71.20,
                'market_value'   => 106800,
                'dividend_yield' => 0.041,
                'monthly_income' => 365,
            ],
            [
                'ticker'         => 'VNQ',
                'shares'         => 800,
                'cost_basis'     => 88.00,
                'price'          => 90.10,
                'market_value'   => 72080,
                'dividend_yield' => 0.044,
                'monthly_income' => 270,
            ],
            [
                'ticker'         => 'VYM',
                'shares'         => 1000,
                'cost_basis'     => 100.00,
                'price'          => 112.00,
                'market_value'   => 112000,
                'dividend_yield' => 0.030,
                'monthly_income' => 280,
            ],
            [
                'ticker'         => 'CASH',
                'shares'         => 0,
                'cost_basis'     => 0.00,
                'price'          => 1.00,
                'market_value'   => 15040,
                'dividend_yield' => 0.000,
                'monthly_income' => 0,
            ],
        ]);
    }
}
