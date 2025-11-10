@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <!-- Product Info Card -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-box-seam"></i> {{ $product->name }}</h4>
                <div>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3">Product Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Product ID:</th>
                                <td>{{ $product->id }}</td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td><strong>{{ $product->name }}</strong></td>
                            </tr>
                            <tr>
                                <th>Category:</th>
                                <td>
                                    <a href="{{ route('categories.show', $product->category) }}" class="badge bg-secondary text-decoration-none">
                                        {{ $product->category->name }}
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th>Description:</th>
                                <td>{{ $product->description ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td>{{ $product->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3">Pricing & Stock</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Unit Price (FC):</th>
                                <td><strong class="text-primary">{{ number_format($product->unit_price_fc, 2) }} FC</strong></td>
                            </tr>
                            <tr>
                                <th>Unit Price (USD):</th>
                                <td><strong class="text-success">${{ number_format($product->unit_price_usd, 2) }}</strong></td>
                            </tr>
                            <tr>
                                <th>Stock Quantity:</th>
                                <td>
                                    @if($product->stock_quantity == 0)
                                        <span class="badge bg-danger">Out of Stock (0)</span>
                                    @elseif($product->stock_quantity < 10)
                                        <span class="badge bg-warning text-dark">Low Stock ({{ $product->stock_quantity }})</span>
                                    @else
                                        <span class="badge bg-success">{{ $product->stock_quantity }} units</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Stock Value (FC):</th>
                                <td><strong>{{ number_format($product->stock_value_fc, 2) }} FC</strong></td>
                            </tr>
                            <tr>
                                <th>Stock Value (USD):</th>
                                <td><strong>${{ number_format($product->stock_value_usd, 2) }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-bag-plus text-primary" style="font-size: 2rem;"></i>
                        <h5 class="mt-2">Add Stock</h5>
                        <p class="text-muted">Record a new purchase to increase stock</p>
                        <a href="{{ route('purchases.create') }}?product={{ $product->id }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> New Purchase
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-cart-check text-success" style="font-size: 2rem;"></i>
                        <h5 class="mt-2">Record Sale</h5>
                        <p class="text-muted">Make a sale and reduce stock</p>
                        <a href="{{ route('sales.create') }}?product={{ $product->id }}" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> New Sale
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales History -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Sales</h5>
                <a href="{{ route('sales.index') }}?product={{ $product->id }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($product->sales->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Quantity</th>
                                <th>Unit Price (FC)</th>
                                <th>Unit Price (USD)</th>
                                <th>Total (FC)</th>
                                <th>Total (USD)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->sales->take(5) as $sale)
                            <tr>
                                <td>{{ $sale->sale_date->format('M d, Y') }}</td>
                                <td>{{ $sale->quantity_sold }}</td>
                                <td>{{ number_format($sale->unit_price_fc, 2) }} FC</td>
                                <td>${{ number_format($sale->unit_price_usd, 2) }}</td>
                                <td><strong>{{ number_format($sale->total_amount_fc, 2) }} FC</strong></td>
                                <td><strong>${{ number_format($sale->total_amount_usd, 2) }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-center text-muted py-4">No sales recorded yet.</p>
                @endif
            </div>
        </div>

        <!-- Purchase History -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-bag"></i> Recent Purchases</h5>
                <a href="{{ route('purchases.index') }}?product={{ $product->id }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($product->purchases->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Quantity</th>
                                <th>Purchase Price (FC)</th>
                                <th>Purchase Price (USD)</th>
                                <th>Total (FC)</th>
                                <th>Total (USD)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->purchases->take(5) as $purchase)
                            <tr>
                                <td>{{ $purchase->purchase_date->format('M d, Y') }}</td>
                                <td>{{ $purchase->quantity_purchased }}</td>
                                <td>{{ number_format($purchase->purchase_price_fc, 2) }} FC</td>
                                <td>${{ number_format($purchase->purchase_price_usd, 2) }}</td>
                                <td><strong>{{ number_format($purchase->total_amount_fc, 2) }} FC</strong></td>
                                <td><strong>${{ number_format($purchase->total_amount_usd, 2) }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-center text-muted py-4">No purchases recorded yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection