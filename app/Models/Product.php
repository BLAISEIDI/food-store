<?php

// app/Models/Product.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'unit_price_fc',
        'stock_quantity',
        'description'
    ];

    protected $casts = [
        'unit_price_fc' => 'decimal:2',
        'stock_quantity' => 'integer',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    // Accessors
    public function getUnitPriceUsdAttribute()
    {
        $rate = ExchangeRate::getCurrentRate();
        return $rate > 0 ? $this->unit_price_fc / $rate : 0;
    }

    public function getStockValueFcAttribute()
    {
        return $this->stock_quantity * $this->unit_price_fc;
    }

    public function getStockValueUsdAttribute()
    {
        return $this->stock_quantity * $this->unit_price_usd;
    }
}