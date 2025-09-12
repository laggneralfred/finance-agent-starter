<?php  
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdviceLog extends Model
{
    protected $fillable = [
        'portfolio_summary',
        'summary',    
        'acct',
        'positions',
        'cash',
        'goals',
        'suggestions',
    ];

    protected $casts = [
        'acct'        => 'array',
        'positions'   => 'array',
        'cash'        => 'array',
        'goals'       => 'array',
        'suggestions' => 'array',
    ];
}
