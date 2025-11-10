@extends('layouts.app')

@section('title', 'Purchase Details')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-bag-plus"></i> Purchase #{{ $purchase->id }}</h4>
                <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Purchase Information</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th>Purchase ID:</th>
                                <td>{{ $purchase->id }}</td>
                            </tr>
                            <tr>
                                <th>Product:</th>
                                <td><a href="{{ route('products.show', $purchase->product) }}">{{ $purchase->product->name }}</a></td>
                            </tr>
                            <tr>
                                <th>Purchase Date:</th>
                                <td>{{ $purchase->purchase_date->format('M d, Y') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Pricing Details</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th>Quantity:</th>
                                <td><strong>{{ $purchase->quantity_purchased }} units</strong></td>
                            </tr>
                            <tr>
                                <th>Unit Price (FC):</th>
                                <td>{{ number_format($purchase->purchase_price_fc, 2) }} FC</td>
                            </tr>
                            <tr>
                                <th>Total (FC):</th>
                                <td><h5 class="text-primary">{{ number_format($purchase->total_amount_fc, 2) }} FC</h5></td>
                            </tr>
                            <tr>
                                <th>Total (USD):</th>
                                <td><h5 class="text-primary">${{ number_format($purchase->total_amount_usd, 2) }}</h5></td>
                            </tr>
                        </table>
                    </div>
                </div>
                @if($purchase->notes)
                <div class="alert alert-info mt-3">
                    <strong>Notes:</strong> {{ $purchase->notes }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection