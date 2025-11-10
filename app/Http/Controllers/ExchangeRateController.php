<?php

namespace App\Http\Controllers;

use App\Models\ExchangeRate;
use Illuminate\Http\Request;

class ExchangeRateController extends Controller
{
    public function index()
    {
        $currentRate = ExchangeRate::latest()->first();
        $rateHistory = ExchangeRate::latest()->take(10)->get();

        return view('exchange-rates.index', compact('currentRate', 'rateHistory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fc_to_usd_rate' => 'required|numeric|min:0.01',
        ]);

        ExchangeRate::create($validated);

        return redirect()->route('exchange-rates.index')
            ->with('success', 'Exchange rate updated successfully!');
    }
}