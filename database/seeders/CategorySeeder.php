<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Fruits & Vegetables'],
            ['name' => 'Dairy Products'],
            ['name' => 'Meat & Poultry'],
            ['name' => 'Bakery'],
            ['name' => 'Beverages'],
            ['name' => 'Snacks'],
            ['name' => 'Canned Goods'],
            ['name' => 'Grains & Cereals'],
            ['name' => 'Frozen Foods'],
            ['name' => 'Condiments & Spices'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}