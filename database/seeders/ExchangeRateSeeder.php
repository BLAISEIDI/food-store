<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExchangeRate;
use Carbon\Carbon;

class ExchangeRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create historical exchange rates
        $rates = [
            ['fc_to_usd_rate' => 2450.00, 'created_at' => Carbon::now()->subDays(30)],
            ['fc_to_usd_rate' => 2480.00, 'created_at' => Carbon::now()->subDays(20)],
            ['fc_to_usd_rate' => 2500.00, 'created_at' => Carbon::now()->subDays(10)],
            ['fc_to_usd_rate' => 2520.00, 'created_at' => Carbon::now()->subDays(5)],
            ['fc_to_usd_rate' => 2550.00, 'created_at' => Carbon::now()],
        ];

        foreach ($rates as $rate) {
            ExchangeRate::create($rate);
        }
    }
}