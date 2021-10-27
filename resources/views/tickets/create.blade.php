@extends('layouts.master')
@section('title', 'Add New Subscription')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Subscription Form</h4>
        </div>
        <form method="POST" action="{{ url('tickets/store') }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="ticketNumber">Ticket Number</label>
                    <input type="text" readonly class="form-control" name="ticket_number" value="{{ $ticket_number }}">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="subscription">Subscriptions</label>
                    <select style="width: 100%;" class="form-control @error('subscription') is-invalid @enderror" name="subscription" id="subscription">
                        <option value="" selected disabled>Select subscription</option>
                        @foreach($subscriptions as $subscription)
                            <option value="{{ $subscription->id }}" {{ old('subscription') == $subscription->id ? 'selected' : '' }}>#{{ $subscription->subscription_id }} - {{ $subscription->user->name }}</option>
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
                    <label for="subject">Subject</label>
                    <input type="text" class="form-control" name="subject" placeholder="Enter subject" value="{{ old('subject') }}">
                    @error('subject')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="body">Body</label>
                    <textarea name="body" class="form-control" placeholder="Enter body">{{ old('body') }}</textarea>
                    @error('body')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('tickets') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        $('#subscription').select2();
    });    
</script>
@endsection