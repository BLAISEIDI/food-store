@extends('layouts.app')

@section('title', 'Purchases')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3"><i class="bi bi-bag-plus"></i> Purchases</h1>
    <a href="{{ route('purchases.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Record Purchase
    </a>
</div>

<!-- Filter Card -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('purchases.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="product" class="form-label">Product</label>
                <select name="product" id="product" class="form-select">
                    <option value="">All Products</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="date_from" class="form-label">From Date</label>
                <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label for="date_to" class="form-label">To Date</label>
                <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card stat-card primary">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Purchases (FC)</h6>
                <h3 class="mb-0">{{ number_format($totalPurchasesFc, 2) }} FC</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card info">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Purchases (USD)</h6>
                <h3 class="mb-0">${{ number_format($totalPurchasesUsd, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Purchases Table -->
<div class="card">
    <div class="card-body">
        @if($purchases->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Purchase Price (FC)</th>
                        <th>Purchase Price (USD)</th>
                        <th>Total (FC)</th>
                        <th>Total (USD)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchases as $purchase)
                    <tr>
                        <td>{{ $purchase->id }}</td>
                        <td>{{ $purchase->purchase_date->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('products.show', $purchase->product) }}" class="text-decoration-none">
                                {{ $purchase->product->name }}
                            </a>
                        </td>
                        <td><span class="badge bg-secondary">{{ $purchase->quantity_purchased }}</span></td>
                        <td>{{ number_format($purchase->purchase_price_fc, 2) }} FC</td>
                        <td>${{ number_format($purchase->purchase_price_usd, 2) }}</td>
                        <td><strong>{{ number_format($purchase->total_amount_fc, 2) }} FC</strong></td>
                        <td><strong>${{ number_format($purchase->total_amount_usd, 2) }}</strong></td>
                        <td>
                            <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-sm btn-info" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="6" class="text-end">Page Total:</th>
                        <th>{{ number_format($purchases->sum('total_amount_fc'), 2) }} FC</th>
                        <th>${{ number_format($purchases->sum('total_amount_usd'), 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $purchases->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-bag-plus" style="font-size: 3rem; color: #ccc;"></i>
            <p class="text-muted mt-3">No purchases recorded yet. Record your first purchase!</p>
            <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Record Purchase
            </a>
        </div>
        @endif
    </div>
</div>
@endsection