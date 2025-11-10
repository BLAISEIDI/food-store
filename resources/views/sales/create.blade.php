@extends('layouts.app')

@section('title', 'Record Sale')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-cart-check"></i> Record New Sale</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('sales.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
                        <select class="form-select @error('product_id') is-invalid @enderror" 
                                id="product_id" name="product_id" required>
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" 
                                    data-price="{{ $product->unit_price_fc }}"
                                    data-stock="{{ $product->stock_quantity }}"
                                    {{ old('product_id', request('product')) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Stock: {{ $product->stock_quantity }}) - {{ number_format($product->unit_price_fc, 2) }} FC
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="stock-warning" class="form-text text-danger" style="display: none;">
                            <i class="bi bi-exclamation-triangle"></i> <span id="stock-message"></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity_sold" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('quantity_sold') is-invalid @enderror" 
                                   id="quantity_sold" name="quantity_sold" value="{{ old('quantity_sold', 1) }}" 
                                   required min="1">
                            @error('quantity_sold')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="sale_date" class="form-label">Sale Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('sale_date') is-invalid @enderror" 
                                   id="sale_date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" required>
                            @error('sale_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="unit_price_fc" class="form-label">Unit Price (FC) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" class="form-control @error('unit_price_fc') is-invalid @enderror" 
                                       id="unit_price_fc" name="unit_price_fc" value="{{ old('unit_price_fc') }}" required readonly>
                                <span class="input-group-text">FC</span>
                                @error('unit_price_fc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Auto-filled from product price</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="unit_price_usd" class="form-label">Unit Price (USD) <span class="text-muted">(Auto-calculated)</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control" 
                                       id="unit_price_usd" name="unit_price_usd" readonly>
                            </div>
                            <div class="form-text">Rate: 1 USD = {{ number_format($currentRate, 2) }} FC</div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <h5 class="alert-heading">Sale Summary</h5>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <strong>Total Amount (FC):</strong>
                                <h4 id="total_fc">0.00 FC</h4>
                            </div>
                            <div class="col-6">
                                <strong>Total Amount (USD):</strong>
                                <h4 id="total_usd">$0.00</h4>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-success" id="submit-btn">
                            <i class="bi bi-save"></i> Record Sale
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
    const productSelect = document.getElementById('product_id');
    const selectedOption = productSelect.options[productSelect.selectedIndex];
    const quantity = parseFloat(document.getElementById('quantity_sold').value) || 0;
    const submitBtn = document.getElementById('submit-btn');
    const stockWarning = document.getElementById('stock-warning');
    const stockMessage = document.getElementById('stock-message');
    
    if (selectedOption.value) {
        const price = parseFloat(selectedOption.dataset.price) || 0;
        const stock = parseInt(selectedOption.dataset.stock) || 0;
        
        // Set prices
        document.getElementById('unit_price_fc').value = price.toFixed(2);
        const priceUSD = exchangeRate > 0 ? price / exchangeRate : 0;
        document.getElementById('unit_price_usd').value = priceUSD.toFixed(2);
        
        // Calculate totals
        const totalFC = price * quantity;
        const totalUSD = priceUSD * quantity;
        
        document.getElementById('total_fc').textContent = totalFC.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' FC';
        document.getElementById('total_usd').textContent = '$' + totalUSD.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        
        // Check stock
        if (stock === 0) {
            stockWarning.style.display = 'block';
            stockMessage.textContent = 'Product is out of stock!';
            submitBtn.disabled = true;
        } else if (quantity > stock) {
            stockWarning.style.display = 'block';
            stockMessage.textContent = `Only ${stock} units available in stock!`;
            submitBtn.disabled = true;
        } else {
            stockWarning.style.display = 'none';
            submitBtn.disabled = false;
        }
    } else {
        document.getElementById('unit_price_fc').value = '';
        document.getElementById('unit_price_usd').value = '';
        document.getElementById('total_fc').textContent = '0.00 FC';
        document.getElementById('total_usd').textContent = '$0.00';
        stockWarning.style.display = 'none';
    }
}

document.getElementById('product_id').addEventListener('change', updateCalculations);
document.getElementById('quantity_sold').addEventListener('input', updateCalculations);

// Initial calculation
updateCalculations();
</script>
@endpush
@endsection