<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Fruits & Vegetables
            ['name' => 'Fresh Tomatoes', 'category_id' => 1, 'unit_price_fc' => 5000, 'stock_quantity' => 50, 'description' => 'Fresh red tomatoes per kg'],
            ['name' => 'Onions', 'category_id' => 1, 'unit_price_fc' => 3000, 'stock_quantity' => 75, 'description' => 'White onions per kg'],
            ['name' => 'Potatoes', 'category_id' => 1, 'unit_price_fc' => 4000, 'stock_quantity' => 100, 'description' => 'Fresh potatoes per kg'],
            ['name' => 'Bananas', 'category_id' => 1, 'unit_price_fc' => 2500, 'stock_quantity' => 60, 'description' => 'Ripe bananas per dozen'],
            ['name' => 'Carrots', 'category_id' => 1, 'unit_price_fc' => 3500, 'stock_quantity' => 40, 'description' => 'Fresh carrots per kg'],
            
            // Dairy Products
            ['name' => 'Fresh Milk', 'category_id' => 2, 'unit_price_fc' => 8000, 'stock_quantity' => 30, 'description' => 'Fresh milk 1 liter'],
            ['name' => 'Cheese', 'category_id' => 2, 'unit_price_fc' => 15000, 'stock_quantity' => 20, 'description' => 'Cheddar cheese 500g'],
            ['name' => 'Butter', 'category_id' => 2, 'unit_price_fc' => 12000, 'stock_quantity' => 25, 'description' => 'Salted butter 250g'],
            ['name' => 'Yogurt', 'category_id' => 2, 'unit_price_fc' => 6000, 'stock_quantity' => 35, 'description' => 'Plain yogurt 500ml'],
            
            // Meat & Poultry
            ['name' => 'Chicken Breast', 'category_id' => 3, 'unit_price_fc' => 25000, 'stock_quantity' => 15, 'description' => 'Fresh chicken breast per kg'],
            ['name' => 'Beef', 'category_id' => 3, 'unit_price_fc' => 35000, 'stock_quantity' => 10, 'description' => 'Fresh beef per kg'],
            ['name' => 'Fish', 'category_id' => 3, 'unit_price_fc' => 20000, 'stock_quantity' => 12, 'description' => 'Fresh fish per kg'],
            
            // Bakery
            ['name' => 'White Bread', 'category_id' => 4, 'unit_price_fc' => 4500, 'stock_quantity' => 45, 'description' => 'Fresh white bread loaf'],
            ['name' => 'Croissants', 'category_id' => 4, 'unit_price_fc' => 3000, 'stock_quantity' => 30, 'description' => 'Butter croissants pack of 6'],
            ['name' => 'Baguette', 'category_id' => 4, 'unit_price_fc' => 2500, 'stock_quantity' => 40, 'description' => 'French baguette'],
            
            // Beverages
            ['name' => 'Orange Juice', 'category_id' => 5, 'unit_price_fc' => 7000, 'stock_quantity' => 25, 'description' => 'Fresh orange juice 1L'],
            ['name' => 'Coca Cola', 'category_id' => 5, 'unit_price_fc' => 5000, 'stock_quantity' => 50, 'description' => 'Coca Cola 1.5L'],
            ['name' => 'Mineral Water', 'category_id' => 5, 'unit_price_fc' => 2000, 'stock_quantity' => 100, 'description' => 'Mineral water 1.5L'],
            ['name' => 'Coffee', 'category_id' => 5, 'unit_price_fc' => 18000, 'stock_quantity' => 15, 'description' => 'Ground coffee 250g'],
            
            // Snacks
            ['name' => 'Potato Chips', 'category_id' => 6, 'unit_price_fc' => 4000, 'stock_quantity' => 60, 'description' => 'Potato chips 150g'],
            ['name' => 'Cookies', 'category_id' => 6, 'unit_price_fc' => 5500, 'stock_quantity' => 40, 'description' => 'Chocolate cookies 200g'],
            ['name' => 'Peanuts', 'category_id' => 6, 'unit_price_fc' => 6000, 'stock_quantity' => 35, 'description' => 'Roasted peanuts 250g'],
            
            // Canned Goods
            ['name' => 'Canned Tomatoes', 'category_id' => 7, 'unit_price_fc' => 4500, 'stock_quantity' => 50, 'description' => 'Canned tomatoes 400g'],
            ['name' => 'Canned Tuna', 'category_id' => 7, 'unit_price_fc' => 8000, 'stock_quantity' => 45, 'description' => 'Canned tuna 185g'],
            ['name' => 'Canned Beans', 'category_id' => 7, 'unit_price_fc' => 3500, 'stock_quantity' => 55, 'description' => 'Canned beans 400g'],
            
            // Grains & Cereals
            ['name' => 'Rice', 'category_id' => 8, 'unit_price_fc' => 12000, 'stock_quantity' => 80, 'description' => 'White rice 2kg'],
            ['name' => 'Pasta', 'category_id' => 8, 'unit_price_fc' => 6000, 'stock_quantity' => 70, 'description' => 'Spaghetti pasta 500g'],
            ['name' => 'Oats', 'category_id' => 8, 'unit_price_fc' => 9000, 'stock_quantity' => 30, 'description' => 'Rolled oats 1kg'],
            ['name' => 'Cornflakes', 'category_id' => 8, 'unit_price_fc' => 11000, 'stock_quantity' => 25, 'description' => 'Cornflakes cereal 500g'],
            
            // Frozen Foods
            ['name' => 'Frozen Vegetables', 'category_id' => 9, 'unit_price_fc' => 7500, 'stock_quantity' => 20, 'description' => 'Mixed frozen vegetables 1kg'],
            ['name' => 'Ice Cream', 'category_id' => 9, 'unit_price_fc' => 10000, 'stock_quantity' => 18, 'description' => 'Vanilla ice cream 1L'],
            ['name' => 'Frozen Pizza', 'category_id' => 9, 'unit_price_fc' => 15000, 'stock_quantity' => 12, 'description' => 'Frozen pizza 400g'],
            
            // Condiments & Spices
            ['name' => 'Ketchup', 'category_id' => 10, 'unit_price_fc' => 5000, 'stock_quantity' => 40, 'description' => 'Tomato ketchup 500ml'],
            ['name' => 'Mayonnaise', 'category_id' => 10, 'unit_price_fc' => 6500, 'stock_quantity' => 35, 'description' => 'Mayonnaise 450ml'],
            ['name' => 'Salt', 'category_id' => 10, 'unit_price_fc' => 1500, 'stock_quantity' => 90, 'description' => 'Table salt 1kg'],
            ['name' => 'Black Pepper', 'category_id' => 10, 'unit_price_fc' => 8000, 'stock_quantity' => 25, 'description' => 'Ground black pepper 100g'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}