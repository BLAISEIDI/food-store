<?php

// app/Models/Purchase.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity_purchased',
        'purchase_price_fc',
        'purchase_price_usd',
        'total_amount_fc',
        'total_amount_usd',
        'purchase_date',
        'notes'
    ];

    protected $casts = [
        'quantity_purchased' => 'integer',
        'purchase_price_fc' => 'decimal:2',
        'purchase_price_usd' => 'decimal:2',
        'total_amount_fc' => 'decimal:2',
        'total_amount_usd' => 'decimal:2',
        'purchase_date' => 'date',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}