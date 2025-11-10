<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\ExchangeRate;
use Carbon\Carbon;

class PurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $currentRate = ExchangeRate::getCurrentRate();

        // Create 50 random purchases over the last 30 days
        for ($i = 0; $i < 50; $i++) {
            $product = $products->random();
            $quantity = rand(10, 50);
            $purchasePrice = $product->unit_price_fc * 0.7; // 30% markup
            $purchasePriceUsd = $currentRate > 0 ? $purchasePrice / $currentRate : 0;
            
            Purchase::create([
                'product_id' => $product->id,
                'quantity_purchased' => $quantity,
                'purchase_price_fc' => $purchasePrice,
                'purchase_price_usd' => $purchasePriceUsd,
                'purchase_date' => Carbon::now()->subDays(rand(1, 30)),
                'notes' => 'Seeded purchase data',
            ]);
        }
    }
}