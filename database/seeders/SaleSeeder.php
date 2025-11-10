<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale;
use App\Models\Product;
use App\Models\ExchangeRate;
use Carbon\Carbon;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::where('stock_quantity', '>', 0)->get();
        $currentRate = ExchangeRate::getCurrentRate();

        // Create 100 random sales over the last 30 days
        for ($i = 0; $i < 100; $i++) {
            $product = $products->random();
            
            // Ensure we don't sell more than available stock
            $maxQuantity = min($product->stock_quantity, 10);
            if ($maxQuantity < 1) continue;
            
            $quantity = rand(1, $maxQuantity);
            $unitPrice = $product->unit_price_fc;
            $unitPriceUsd = $currentRate > 0 ? $unitPrice / $currentRate : 0;
            
            Sale::create([
                'product_id' => $product->id,
                'quantity_sold' => $quantity,
                'unit_price_fc' => $unitPrice,
                'unit_price_usd' => $unitPriceUsd,
                'total_amount_fc' => $unitPrice * $quantity,
                'total_amount_usd' => $unitPriceUsd * $quantity,
                'sale_date' => Carbon::now()->subDays(rand(0, 30)),
                'notes' => 'Seeded sale data',
            ]);
            
            // Update product stock
            $product->decrement('stock_quantity', $quantity);
        }
    }
}