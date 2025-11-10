<?php
// app/Models/ExchangeRate.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    use HasFactory;

    protected $fillable = ['fc_to_usd_rate'];

    protected $casts = [
        'fc_to_usd_rate' => 'decimal:2',
    ];

    // Get the current exchange rate
    public static function getCurrentRate()
    {
        return self::latest()->first()?->fc_to_usd_rate ?? 0;
    }
}