@extends('layouts.master')
@section('title', 'Update Announcement')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Update Announcement Form</h4>
        </div>
        
        <form method="POST" action="{{ url('announcements/update', $announcement->id) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="announcementContent">Content</label>
                    <textarea name="content" id="announcementContent" class="form-control @error('content') is-invalid @enderror" rows="5" placeholder="Enter announcement content">{{ old('content', $announcement->content) }}</textarea>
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
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" name="start_date" id="startDate" value="{{ old('start_date', \Carbon\Carbon::parse($announcement->created_date)->toDateString()) }}">
                    @error('start_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-3">
                    <label for="startTime">Start Time</label>
                    <input type="time" class="form-control @error('start_time') is-invalid @enderror" name="start_time" id="startTime" value="{{ old('start_time', \Carbon\Carbon::parse($announcement->created_date)->toTimeString()) }}">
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
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" name="end_date" id="endDate" value="{{ old('end_date', \Carbon\Carbon::parse($announcement->ended_date)->toDateString()) }}">
                    @error('end_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-3">
                    <label for="endTime">End Time</label>
                    <input type="time" class="form-control @error('end_time') is-invalid @enderror" name="end_time" id="endTime" value="{{ old('end_time', \Carbon\Carbon::parse($announcement->ended_date)->toTimeString()) }}">
                    @error('end_time')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('announcements') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection