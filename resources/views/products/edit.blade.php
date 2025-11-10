@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Product</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $product->name) }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('category_id') is-invalid @enderror" 
                                    id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="unit_price_fc" class="form-label">Unit Price (FC) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control @error('unit_price_fc') is-invalid @enderror" 
                                       id="unit_price_fc" name="unit_price_fc" 
                                       value="{{ old('unit_price_fc', $product->unit_price_fc) }}" required>
                                <span class="input-group-text">FC</span>
                                @error('unit_price_fc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="unit_price_usd" class="form-label">Unit Price (USD) <span class="text-muted">(Auto-calculated)</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" class="form-control" id="unit_price_usd" readonly>
                            </div>
                            <div class="form-text">Current Rate: 1 USD = {{ number_format($currentRate, 2) }} FC</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="stock_quantity" class="form-label">Stock Quantity</label>
                            <input type="number" class="form-control" 
                                   id="stock_quantity_display" 
                                   value="{{ $product->stock_quantity }}" readonly>
                            <div class="form-text">
                                Use <a href="{{ route('purchases.create') }}?product={{ $product->id }}">Purchases</a> to add stock
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock Value</label>
                            <div class="alert alert-info mb-0">
                                <strong id="stock_value_fc">0.00 FC</strong> ≈ <strong id="stock_value_usd">$0.00</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const exchangeRate = {{ $currentRate ?? 0 }};
const stockQuantity = {{ $product->stock_quantity }};

function calculatePrices() {
    const priceFC = parseFloat(document.getElementById('unit_price_fc').value) || 0;
    
    // Calculate USD price
    const priceUSD = exchangeRate > 0 ? priceFC / exchangeRate : 0;
    document.getElementById('unit_price_usd').value = priceUSD.toFixed(2);
    
    // Calculate stock values
    const stockValueFC = priceFC * stockQuantity;
    const stockValueUSD = priceUSD * stockQuantity;
    
    document.getElementById('stock_value_fc').textContent = stockValueFC.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' FC';
    document.getElementById('stock_value_usd').textContent = '$' + stockValueUSD.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

document.getElementById('unit_price_fc').addEventListener('input', calculatePrices);

// Initial calculation
calculatePrices();
</script>
@endpush
@endsection