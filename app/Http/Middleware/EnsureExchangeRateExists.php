<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ExchangeRate;

class EnsureExchangeRateExists
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $currentRate = ExchangeRate::latest()->first();
        
        if (!$currentRate) {
            return redirect()->route('exchange-rates.index')
                ->with('error', 'Please set an exchange rate before proceeding.');
        }
        
        return $next($request);
    }
}