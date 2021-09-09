@extends('layouts.master')
@section('title', 'Update Commission')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Commission Form</h4>
        </div>
        <form method="POST" action="{{ url('commissions/update', $commission->id) }}" class="mb-5">
            @csrf
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show col-md-6" role="alert">
                    <strong>Oops!</strong> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>  
            @endif
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="agentName">Agent</label>
                    <select style="width: 100%;" class="form-control @error('agent') is-invalid @enderror" name="agent" id="agentName">
                        <option value="" selected disabled>Select agent</option>
                        @foreach($all_users as $user)
                            <option value="{{ $user->id }}" {{ old('agent', $commission->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('agent')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="subscriptionName">Subscription</label>
                    <select style="width: 100%;" class="form-control @error('subscription') is-invalid @enderror" name="subscription" id="subscriptionName">
                        <option value="" selected disabled>Select subscription</option>
                        @foreach($subscriptions as $subscription)
                            <option value="{{ $subscription->id }}" {{ old('subscription', $commission->subscription_id) == $subscription->id ? 'selected' : '' }}>{{ $subscription->subscription_id }} - {{ $subscription->user->name }}</option>
                        @endforeach
                    </select>
                    @error('subscription')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="type">Type</label>
                    <select class="form-control @error('type') is-invalid @enderror" name="type" id="type">
                        <option value="" selected disabled>Select commission type</option>
                        <option value="percentage" {{ old('type', $commission->type) == 'percentage' ? 'selected' : '' }}>Percentage</option>
                        <option value="rate" {{ old('type', $commission->type) == 'rate' ? 'selected' : '' }}>Rate</option>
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
                    <label for="status">Status</label>
                    <select class="form-control @error('status') is-invalid @enderror" name="status" id="status">
                        <option value="" selected disabled>Select status</option>
                        <option value="unpaid" {{ old('status', $commission->status) == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="paid" {{ old('status', $commission->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row" id="paymentDateContainer" @if(old('status', $commission->status) == 'unpaid') hidden @endif>
                <div class="form-group col-md-6">
                    <label for="paymentDate">Payment Date</label>
                    <input type="date" class="form-control @error('payment_date') is-invalid @enderror" name="payment_date" id="paymentDate" value="{{ old('payment_date', $commission->payment_date) }}">
                    @error('payment_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="amount">Amount</label>
                    <input type="number" min="1" class="form-control @error('amount') is-invalid @enderror" name="amount" id="amount" placeholder="Enter amount" value="{{ old('amount', $commission->amount) }}">
                    @error('amount')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('commissions') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3" id="submitPayment">Update</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        $('#agentName').select2();
        $('#subscriptionName').select2();

        $('#status').change(function(){
            var val = $('#status option:selected').val();

            if(val == 'paid'){
                $('#paymentDateContainer').removeAttr('hidden');
            }else{
                $('#paymentDateContainer').attr('hidden', true);
            }
        });

        $('#submitPayment').click(function(){
            $('#submitPayment').attr('hidden', true);
        });
    });    
</script>
@endsection