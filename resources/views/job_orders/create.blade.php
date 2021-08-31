@extends('layouts.master')
@section('title', 'Add New Job Order')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Job Order Form</h4>
        </div>
        <form method="POST" action="{{ url('job-orders/store', $subscription->id) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="subsID">Account No.</label>
                    <input type="text" readonly class="form-control @error('subscription_id') is-invalid @enderror" name="subscription_id" id="subsID" value="{{ old('subscription_id', $subscription->subscription_id) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientName">Client</label>
                    <input type="text" readonly class="form-control @error('client') is-invalid @enderror" name="client" id="clientName" value="{{ old('client', $subscription->user->name) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="planName">Plan</label>
                    <input type="text" readonly class="form-control @error('plan') is-invalid @enderror" name="plan" id="planName" value="{{ old('plan', $subscription->plan->name) }}">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="transactionDate">Transaction Date</label>
                    <input type="date" class="form-control @error('transaction_date') is-invalid @enderror" name="transaction_date" id="transactionDate" value="{{ old('transaction_date', $subscription->transaction_date) }}">
                    @error('transaction_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="lcpNo">LCP No.</label>
                    <input type="text" class="form-control @error('lcp_no') is-invalid @enderror" placeholder="Enter LCP No" name="lcp_no" id="lcpNo" value="{{ old('lcp_no') }}">
                    @error('lcp_no')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="napNo">NAP No.</label>
                    <input type="text" class="form-control @error('nap_no') is-invalid @enderror" placeholder="Enter NAP No" name="nap_no" id="napNo" value="{{ old('nap_no') }}">
                    @error('nap_no')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="portNo">PORT No.</label>
                    <input type="text" class="form-control @error('port_no') is-invalid @enderror" placeholder="Enter PORT No" name="port_no" id="portNo" value="{{ old('port_no') }}">
                    @error('port_no')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="spanNo">SPAN No.</label>
                    <input type="text" class="form-control @error('span_no') is-invalid @enderror" placeholder="Enter SPAN No" name="span_no" id="spanNo" value="{{ old('span_no') }}">
                    @error('span_no')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="oltNo">OLT No.</label>
                    <input type="text" class="form-control @error('olt_no') is-invalid @enderror" placeholder="Enter OLT No" name="olt_no" id="oltNo" value="{{ old('olt_no') }}">
                    @error('olt_no')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="remarks">Remarks</label>
                    <input type="text" class="form-control @error('remarks') is-invalid @enderror" placeholder="Enter remarks" name="remarks" id="remarks" value="{{ old('remarks') }}">
                    @error('remarks')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>


           

            <a href="{{ url('subscriptions/view', $subscription->id) }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function(){
    });    
</script>
@endsection