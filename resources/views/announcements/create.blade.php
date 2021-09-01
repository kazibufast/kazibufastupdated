@extends('layouts.master')
@section('title', 'Create New Announcement')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>New Announcement Form</h4>
        </div>
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show col-md-6" role="alert">
                <strong>Oops!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif
        <form method="POST" action="{{ url('announcements/store') }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="announcementContent">Content</label>
                    <textarea name="content" id="announcementContent" class="form-control @error('content') is-invalid @enderror" rows="5" placeholder="Enter announcement content">{{ old('content') }}</textarea>
                    @error('content')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="startDate">Start Date</label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" name="start_date" id="startDate" value="{{ old('start_date', \Carbon\Carbon::now()->toDateString()) }}">
                    @error('start_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-3">
                    <label for="startTime">Start Time</label>
                    <input type="time" class="form-control @error('start_time') is-invalid @enderror" name="start_time" id="startTime" value="{{ old('start_time', \Carbon\Carbon::now()->toTimeString()) }}">
                    @error('start_time')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="endDate">End Date</label>
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" name="end_date" id="endDate" value="{{ old('end_date', \Carbon\Carbon::now()->toDateString()) }}">
                    @error('end_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-3">
                    <label for="endTime">End Time</label>
                    <input type="time" class="form-control @error('end_time') is-invalid @enderror" name="end_time" id="endTime" value="{{ old('end_time', \Carbon\Carbon::now()->addHours(1)->toTimeString()) }}">
                    @error('end_time')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('announcements') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection