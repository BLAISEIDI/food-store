@extends('layouts.app')

@section('title', 'Sale Details')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-cart-check"></i> Sale #{{ $sale->id }}</h4>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="mb-3">Sale Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Sale ID:</th>
                                <td>{{ $sale->id }}</td>
                            </tr>
                            <tr>
                                <th>Product:</th>
                                <td>
                                    <a href="{{ route('products.show', $sale->product) }}">
                                        {{ $sale->product->name }}
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Category:</th>
                                <td>
                                    <span class="badge bg-secondary">{{ $sale->product->category->name }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Sale Date:</th>
                                <td>{{ $sale->sale_date->format('M d, Y') }}</td>
                            </tr>
                            <tr>
                                <th>Recorded:</th>
                                <td>{{ $sale->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3">Pricing Details</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Quantity Sold:</th>
                                <td><strong>{{ $sale->quantity_sold }} units</strong></td>
                            </tr>
                            <tr>
                                <th>Unit Price (FC):</th>
                                <td>{{ number_format($sale->unit_price_fc, 2) }} FC</td>
                            </tr>
                            <tr>
                                <th>Unit Price (USD):</th>
                                <td>${{ number_format($sale->unit_price_usd, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Total Amount (FC):</th>
                                <td><h5 class="text-success mb-0">{{ number_format($sale->total_amount_fc, 2) }} FC</h5></td>
                            </tr>
                            <tr>
                                <th>Total Amount (USD):</th>
                                <td><h5 class="text-success mb-0">${{ number_format($sale->total_amount_usd, 2) }}</h5></td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($sale->notes)
                <div class="alert alert-info">
                    <strong>Notes:</strong><br>
                    {{ $sale->notes }}
                </div>
                @endif

                <div class="alert alert-light">
                    <div class="row text-center">
                        <div class="col-md-6">
                            <i class="bi bi-cash-stack text-success" style="font-size: 2rem;"></i>
                            <h6 class="mt-2">Revenue Generated</h6>
                            <h4 class="text-success">{{ number_format($sale->total_amount_fc, 2) }} FC</h4>
                            <p class="text-muted mb-0">≈ ${{ number_format($sale->total_amount_usd, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <i class="bi bi-box-seam text-primary" style="font-size: 2rem;"></i>
                            <h6 class="mt-2">Current Product Stock</h6>
                            <h4 class="text-primary">{{ $sale->product->stock_quantity }} units</h4>
                            <p class="text-muted mb-0">{{ $sale->product->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection