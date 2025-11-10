[extends('layouts.app')](cci:4://file://extends('layouts.app'):0:0-0:0)

[section('title',](cci:4://file://section('title',:0:0-0:0) 'Record Purchase')

[section('content')](cci:4://file://section('content'):0:0-0:0)
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-bag-plus"></i> Record New Purchase</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('purchases.store') }}" method="POST">
                    [csrf](cci:4://file://csrf:0:0-0:0)
                    
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
                        <select class="form-select [error('product_id')](cci:4://file://error('product_id'):0:0-0:0) is-invalid [enderror"](cci:4://file://enderror":0:0-0:0) 
                                id="product_id" name="product_id" required>
                            <option value="">Select Product</option>
                            [foreach($products](cci:4://file://foreach($products:0:0-0:0) as $product)
                                <option value="{{ $product->id }}" 
                                    data-price="{{ $product->unit_price_fc }}"
                                    data-stock="{{ $product->stock_quantity }}"
                                    {{ old('product_id', request('product')) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Current Stock: {{ $product->stock_quantity }})
                                </option>
                            [endforeach](cci:4://file://endforeach:0:0-0:0)
                        </select>
                        [error('product_id')](cci:4://file://error('product_id'):0:0-0:0)
                            <div class="invalid-feedback">{{ $message }}</div>
                        [enderror](cci:4://file://enderror:0:0-0:0)
                        <div class="form-text">
                            <i class="bi bi-info-circle"></i> Current stock will be updated after purchase
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity_purchased" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control [error('quantity_purchased')](cci:4://file://error('quantity_purchased'):0:0-0:0) is-invalid [enderror"](cci:4://file://enderror":0:0-0:0) 
                                   id="quantity_purchased" name="quantity_purchased" value="{{ old('quantity_purchased', 1) }}" 
                                   required min="1">
                            [error('quantity_purchased')](cci:4://file://error('quantity_purchased'):0:0-0:0)
                                <div class="invalid-feedback">{{ $message }}</div>
                            [enderror](cci:4://file://enderror:0:0-0:0)
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="purchase_date" class="form-label">Purchase Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control [error('purchase_date')](cci:4://file://error('purchase_date'):0:0-0:0) is-invalid [enderror"](cci:4://file://enderror":0:0-0:0) 
                                   id="purchase_date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                            [error('purchase_date')](cci:4://file://error('purchase_date'):0:0-0:0)
                                <div class="invalid-feedback">{{ $message }}</div>
                            [enderror](cci:4://file://enderror:0:0-0:0)
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="purchase_price_fc" class="form-label">Purchase Price (FC) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control [error('purchase_price_fc')](cci:4://file://error('purchase_price_fc'):0:0-0:0) is-invalid [enderror"](cci:4://file://enderror":0:0-0:0) 
                                       id="purchase_price_fc" name="purchase_price_fc" value="{{ old('purchase_price_fc') }}" required>
                                <span class="input-group-text">FC</span>
                                [error('purchase_price_fc')](cci:4://file://error('purchase_price_fc'):0:0-0:0)
                                    <div class="invalid-feedback">{{ $message }}</div>
                                [enderror](cci:4://file://enderror:0:0-0:0)
                            </div>
                            <div class="form-text">Cost per unit in Congolese Franc</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="purchase_price_usd" class="form-label">Purchase Price (USD) <span class="text-muted">(Auto-calculated)</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control" 
                                       id="purchase_price_usd" name="purchase_price_usd" readonly>
                            </div>
                            <div class="form-text">Rate: 1 USD = {{ number_format($currentRate, 2) }} FC</div>
                        </div>
                    </div>

                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-info-circle"></i> 
                        Current stock: {{ $product->stock_quantity }} units
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Record Purchase
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>@extends('layouts.app')

@section('title', 'Record Purchase')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-bag-plus"></i> Record New Purchase</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('purchases.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
                        <select class="form-select @error('product_id') is-invalid @enderror" 
                                id="product_id" name="product_id" required>
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id', request('product')) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity_purchased" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('quantity_purchased') is-invalid @enderror" 
                                   id="quantity_purchased" name="quantity_purchased" value="{{ old('quantity_purchased', 1) }}" required min="1">
                            @error('quantity_purchased')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="purchase_date" class="form-label">Purchase Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                   id="purchase_date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                            @error('purchase_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="purchase_price_fc" class="form-label">Purchase Price (FC) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control @error('purchase_price_fc') is-invalid @enderror" 
                                       id="purchase_price_fc" name="purchase_price_fc" value="{{ old('purchase_price_fc') }}" required>
                                <span class="input-group-text">FC</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="purchase_price_usd" class="form-label">Purchase Price (USD)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control" id="purchase_price_usd" name="purchase_price_usd" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <strong>Total Cost:</strong> <span id="total_fc">0.00 FC</span> ≈ <span id="total_usd">$0.00</span>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Record Purchase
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

function updateCalculations() {
    const priceFC = parseFloat(document.getElementById('purchase_price_fc').value) || 0;
    const quantity = parseFloat(document.getElementById('quantity_purchased').value) || 0;
    
    const priceUSD = exchangeRate > 0 ? priceFC / exchangeRate : 0;
    document.getElementById('purchase_price_usd').value = priceUSD.toFixed(2);
    
    const totalFC = priceFC * quantity;
    const totalUSD = priceUSD * quantity;
    
    document.getElementById('total_fc').textContent = totalFC.toFixed(2) + ' FC';
    document.getElementById('total_usd').textContent = '$' + totalUSD.toFixed(2);
}

document.getElementById('purchase_price_fc').addEventListener('input', updateCalculations);
document.getElementById('quantity_purchased').addEventListener('input', updateCalculations);
</script>
@endpush
@endsection