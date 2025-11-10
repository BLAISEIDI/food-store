<?php

// app/Models/Sale.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity_sold',
        'unit_price_fc',
        'unit_price_usd',
        'total_amount_fc',
        'total_amount_usd',
        'sale_date',
        'notes'
    ];

    protected $casts = [
        'quantity_sold' => 'integer',
        'unit_price_fc' => 'decimal:2',
        'unit_price_usd' => 'decimal:2',
        'total_amount_fc' => 'decimal:2',
        'total_amount_usd' => 'decimal:2',
        'sale_date' => 'date',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Calculate total amount in FC
    public function calculateTotalFc()
    {
        return $this->quantity_sold * $this->unit_price_fc;
    }

    // Calculate total amount in USD
    public function calculateTotalUsd()
    {
        return $this->quantity_sold * $this->unit_price_usd;
    }
}