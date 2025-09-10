<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioSnapshot extends Model
{
    protected $fillable = [
        'snapshot_date',
        'ticker',
        'shares',
        'cost_basis',
        'price',
        'market_value',
    ];
}
