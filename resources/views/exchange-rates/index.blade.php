@extends('layouts.app')

@section('title', 'Exchange Rate')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-currency-exchange"></i> Exchange Rate Management</h4>
            </div>
            <div class="card-body">
                @if($currentRate)
                <div class="alert alert-info">
                    <h5><i class="bi bi-info-circle"></i> Current Exchange Rate</h5>
                    <h2 class="mb-0">1 USD = {{ number_format($currentRate->fc_to_usd_rate, 2) }} FC</h2>
                    <small class="text-muted">Last updated: {{ $currentRate->updated_at->format('M d, Y H:i') }}</small>
                </div>
                @else
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> No exchange rate set. Please set one below.
                </div>
                @endif

                <form action="{{ route('exchange-rates.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="fc_to_usd_rate" class="form-label">New Exchange Rate <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">1 USD =</span>
                            <input type="number" step="0.01" class="form-control @error('fc_to_usd_rate') is-invalid @enderror" 
                                   id="fc_to_usd_rate" name="fc_to_usd_rate" 
                                   value="{{ old('fc_to_usd_rate', $currentRate->fc_to_usd_rate ?? '') }}" required>
                            <span class="input-group-text">FC</span>
                            @error('fc_to_usd_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Enter how many Congolese Francs equal 1 US Dollar</div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-save"></i> Update Exchange Rate
                    </button>
                </form>

                <hr class="my-4">

                <h5><i class="bi bi-clock-history"></i> Rate History</h5>
                @if($rateHistory->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Rate (1 USD = X FC)</th>
                                <th>Updated By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rateHistory as $rate)
                            <tr>
                                <td>{{ $rate->created_at->format('M d, Y H:i') }}</td>
                                <td><strong>{{ number_format($rate->fc_to_usd_rate, 2) }} FC</strong></td>
                                <td>{{ $rate->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted">No rate history available.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection