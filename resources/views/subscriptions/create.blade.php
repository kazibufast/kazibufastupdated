@extends('layouts.master')
@section('title', 'Add New Subscription')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Subscription Form</h4>
        </div>
        <form method="POST" action="{{ url('subscriptions/store') }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="subsID">Subscription ID</label>
                    <input type="text" readonly class="form-control @error('subscription_id') is-invalid @enderror" name="subscription_id" id="subsID" value="{{ old('subscription_id', $subscription_id) }}">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientName">Client</label>
                    <select class="form-control @error('client') is-invalid @enderror" name="client" id="clientName">
                        <option value="" selected disabled>Select client</option>
                        @foreach($users as $user)
                            @if($user->subscriptions->where('status', 'active')->count() < 1)
                                <option value="{{ $user->id }}" {{ old('client') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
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
                            <option value="{{ $plan->id }}" {{ old('plan') == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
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
                    <label for="startDate">Start Date</label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" name="start_date" id="startDate" value="{{ old('start_date', \Carbon\Carbon::now()->toDateString()) }}">
                    @error('start_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="nextDue">Next Due Date</label>
                    <input type="date" class="form-control @error('next_due_date') is-invalid @enderror" name="next_due_date" id="nextDue" value="{{ old('next_due_date', \Carbon\Carbon::now()->addMonths(1)->toDateString()) }}">
                    @error('next_due_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('users') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        $('#clientName').select2();
        $('#planName').select2();
    });    
</script>
@endsection