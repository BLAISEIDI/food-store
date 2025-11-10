<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with('product');

        // Apply filters
        if ($request->filled('product')) {
            $query->where('product_id', $request->product);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('purchase_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('purchase_date', '<=', $request->date_to);
        }

        $purchases = $query->latest('purchase_date')->paginate(15);
        $products = Product::all();

        // Calculate totals
        $totalPurchasesFc = $query->sum('total_amount_fc');
        $totalPurchasesUsd = $query->sum('total_amount_usd');

        return view('purchases.index', compact('purchases', 'products', 'totalPurchasesFc', 'totalPurchasesUsd'));
    }

    public function create()
    {
        $products = Product::all();
        $currentRate = ExchangeRate::getCurrentRate();

        return view('purchases.create', compact('products', 'currentRate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_purchased' => 'required|integer|min:1',
            'purchase_price_fc' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        DB::transaction(function () use ($validated, $product) {
            $currentRate = ExchangeRate::getCurrentRate();
            $purchasePriceUsd = $currentRate > 0 ? $validated['purchase_price_fc'] / $currentRate : 0;

            // Create purchase
            Purchase::create([
                'product_id' => $validated['product_id'],
                'quantity_purchased' => $validated['quantity_purchased'],
                'purchase_price_fc' => $validated['purchase_price_fc'],
                'purchase_price_usd' => $purchasePriceUsd,
                'total_amount_fc' => $validated['purchase_price_fc'] * $validated['quantity_purchased'],
                'total_amount_usd' => $purchasePriceUsd * $validated['quantity_purchased'],
                'purchase_date' => $validated['purchase_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Update product stock
            $product->increment('stock_quantity', $validated['quantity_purchased']);
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase recorded successfully!');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('product.category');
        return view('purchases.show', compact('purchase'));
    }
}