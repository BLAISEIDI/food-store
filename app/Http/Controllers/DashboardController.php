<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentRate = ExchangeRate::latest()->first();
        
        // Key Metrics
        $totalProducts = Product::count();
        $totalStockValueFc = Product::all()->sum('stock_value_fc');
        $totalStockValueUsd = Product::all()->sum('stock_value_usd');
        
        // Sales metrics
        $todaySalesFc = Sale::whereDate('sale_date', Carbon::today())->sum('total_amount_fc');
        $todaySalesUsd = Sale::whereDate('sale_date', Carbon::today())->sum('total_amount_usd');
        $monthlySalesFc = Sale::whereMonth('sale_date', Carbon::now()->month)->sum('total_amount_fc');
        $monthlySalesUsd = Sale::whereMonth('sale_date', Carbon::now()->month)->sum('total_amount_usd');
        
        // Low stock products
        $lowStockProducts = Product::where('stock_quantity', '<=', 10)
            ->orderBy('stock_quantity')
            ->take(5)
            ->get();
        
        // Recent sales
        $recentSales = Sale::with('product')
            ->latest('sale_date')
            ->take(5)
            ->get();
        
        // Sales trend (last 7 days)
        $salesTrend = [];
        $salesChartLabels = [];
        $salesChartDataFc = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $salesChartLabels[] = $date->format('M d');
            $salesChartDataFc[] = Sale::whereDate('sale_date', $date)->sum('total_amount_fc');
            
            $salesTrend[] = [
                'date' => $date->format('M d'),
                'fc' => Sale::whereDate('sale_date', $date)->sum('total_amount_fc'),
                'usd' => Sale::whereDate('sale_date', $date)->sum('total_amount_usd'),
            ];
        }
        
        // Top categories by sales
        $topCategoriesData = Product::with('category')
            ->join('sales', 'products.id', '=', 'sales.product_id')
            ->selectRaw('products.category_id, SUM(sales.total_amount_fc) as total_sales')
            ->groupBy('products.category_id')
            ->orderByDesc('total_sales')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->category->name ?? 'Unknown',
                    'total' => $item->total_sales,
                ];
            });
        
        $categoryLabels = $topCategoriesData->pluck('name')->toArray();
        $categoryData = $topCategoriesData->pluck('total')->toArray();
        $topCategories = $topCategoriesData;

        return view('dashboard', compact(
            'currentRate',
            'totalProducts',
            'totalStockValueFc',
            'totalStockValueUsd',
            'todaySalesFc',
            'todaySalesUsd',
            'monthlySalesFc',
            'monthlySalesUsd',
            'lowStockProducts',
            'recentSales',
            'salesTrend',
            'topCategories',
            'salesChartLabels',
            'salesChartDataFc',
            'categoryLabels',
            'categoryData'
        ));
    }
}