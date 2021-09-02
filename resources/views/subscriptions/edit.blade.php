@extends('layouts.master')
@section('title', 'Update Subscription')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Subscription Form</h4>
        </div>
        <form method="POST" action="{{ url('subscriptions/update', $subscription->id) }}" class="mb-5">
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
                    <select class="form-control @error('client') is-invalid @enderror" name="client" id="clientName">
                        <option value="" selected disabled>Select client</option>
                        @foreach($users as $user)
                            @if($user->subscriptions->where('status', 'active')->count() < 1)
                                <option value="{{ $user->id }}" {{ old('client', $subscription->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    @error('client')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="planName">Plan</label>
                    <select class="form-control @error('plan') is-invalid @enderror" name="plan" id="planName">
                        <option value="" selected disabled>Select plan</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ old('plan', $subscription->plan_id) == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                        @endforeach
                    </select>
                    @error('client')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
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
                    <label for="referralId">Referral</label>
                    <select class="form-control @error('referral') is-invalid @enderror" name="referral" id="referralId">
                        <option value="" selected disabled>Select referral</option>
                        <option value="">No referral</option>
                        @foreach($all_users as $user)
                            @if($user->subscriptions->where('status', 'active')->count() < 1)
                                <option value="{{ $user->id }}" {{ old('referral', $subscription->referred_by) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    @error('referral')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('subscriptions') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        $('#clientName').select2();
        $('#planName').select2();
        $('#referralId').select2();
    });    
</script>
@endsection