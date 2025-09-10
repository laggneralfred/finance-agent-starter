<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioMonitor extends Model
{
    protected $fillable = [
        'date',
        'ticker',
        'shares',
        'price',
        'market_value',
        'dividend_yield',
        'annual_dividend',
        'monthly_income',
        'treasury_3m',
        'treasury_10y',
        'fed_funds',
        'inflation',
        'notes',
    ];
}
