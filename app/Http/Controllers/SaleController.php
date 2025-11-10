<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with('product');

        // Apply filters
        if ($request->filled('product')) {
            $query->where('product_id', $request->product);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        $sales = $query->latest('sale_date')->paginate(15);
        $products = Product::all();

        // Calculate totals
        $totalSalesFc = $query->sum('total_amount_fc');
        $totalSalesUsd = $query->sum('total_amount_usd');

        return view('sales.index', compact('sales', 'products', 'totalSalesFc', 'totalSalesUsd'));
    }

    public function create()
    {
        $products = Product::where('stock_quantity', '>', 0)->get();
        $currentRate = ExchangeRate::getCurrentRate();

        return view('sales.create', compact('products', 'currentRate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_sold' => 'required|integer|min:1',
            'unit_price_fc' => 'required|numeric|min:0',
            'sale_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Check stock availability
        if ($product->stock_quantity < $validated['quantity_sold']) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Insufficient stock! Only ' . $product->stock_quantity . ' units available.');
        }

        DB::transaction(function () use ($validated, $product) {
            $currentRate = ExchangeRate::getCurrentRate();
            $unitPriceUsd = $currentRate > 0 ? $validated['unit_price_fc'] / $currentRate : 0;

            // Create sale
            Sale::create([
                'product_id' => $validated['product_id'],
                'quantity_sold' => $validated['quantity_sold'],
                'unit_price_fc' => $validated['unit_price_fc'],
                'unit_price_usd' => $unitPriceUsd,
                'total_amount_fc' => $validated['unit_price_fc'] * $validated['quantity_sold'],
                'total_amount_usd' => $unitPriceUsd * $validated['quantity_sold'],
                'sale_date' => $validated['sale_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Update product stock
            $product->decrement('stock_quantity', $validated['quantity_sold']);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale recorded successfully!');
    }

    public function show(Sale $sale)
    {
        $sale->load('product.category');
        return view('sales.show', compact('sale'));
    }
}