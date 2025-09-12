<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use function Laravel\Prompts\clear;

class AdviceTransaction extends Model
{
    protected $fillable = [
        'date',
        'action',
        'from_asset',
        'to_asset',
        'amount',
        'time_horizon',
        'notes',
    ];
}