@extends('layouts.master')
@section('title', 'System Settings')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>System Settings</h4>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif
        <form method="POST" action="{{ url('system-settings/update') }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="dueDate">Due Date Notification (Sending due date notifications before count of days)</label>
                    <input type="number" steps="1" class="form-control @error('due_date_notification') is-invalid @enderror" name="due_date_notification" id="dueDate" placeholder="Enter number of days" value="{{ old('due_date_notification', $setting->due_date_notification) }}">
                    @error('due_date_notification')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('/') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection