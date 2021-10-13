@extends('layouts.master')
@section('title', 'Update Transaction')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Update Transaction Form</h4>
        </div>
        <form method="POST" action="{{ url('cashflow/update', $cashflow->id) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="referenceNumber">Reference Number</label>
                    <input type="text" class="form-control @error('reference_number') is-invalid @enderror" name="reference_number" id="referenceNumber" placeholder="Enter reference number" value="{{ old('reference_number', $cashflow->reference_number) }}">
                    @error('reference_number')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="transactionDetails">Transaction Details</label>
                    <input type="text" class="form-control @error('details') is-invalid @enderror" name="details" id="transactionDetails" placeholder="Enter transaction details" value="{{ old('details', $cashflow->details) }}">
                    @error('details')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="transactionDate">Transaction Date</label>
                    <input type="date" class="form-control @error('date') is-invalid @enderror" name="date" id="transactionDate"  value="{{ old('date', $cashflow->date) }}">
                    @error('date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="payment_mode">Payment Mode</label>
                    <select class="form-control @error('payment_mode') is-invalid @enderror" name="payment_mode" id="payment_mode" required>
                        <option value="" selected disabled>Select payment mode</option>
                        <option value="cash" {{ old('payment_mode', $cashflow->payment_mode) == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="gcash" {{ old('payment_mode', $cashflow->payment_mode) == 'gcash' ? 'selected' : '' }}>GCash</option>
                        <option value="paymaya" {{ old('payment_mode', $cashflow->payment_mode) == 'paymaya' ? 'selected' : '' }}>Paymaya</option>
                        <option value="bank_transfer" {{ old('payment_mode', $cashflow->payment_mode) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                    @error('payment_mode')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="transactionType">Transaction Type</label>
                    <select name="type" id="transaction" class="form-control @error('type') is-invalid @enderror">
                        <option value="" selected disabled>Select transaction type</option>
                        <option value="in" {{ old('type', $cashflow->type) == 'in' ? 'selected' : '' }}>Cash In</option>
                        <option value="out" {{ old('type', $cashflow->type) == 'out' ? 'selected' : '' }}>Cash Out</option>
                    </select>
                    @error('type')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="amount">Amount</label>
                    <input type="number" min=".0" steps="any" class="form-control @error('amount') is-invalid @enderror" placeholder="Enter amount" name="amount" id="amount"  value="{{ old('amount', $amount) }}">
                    @error('amount')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('cashflow') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection