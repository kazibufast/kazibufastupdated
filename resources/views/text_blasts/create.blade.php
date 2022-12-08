@extends('layouts.master')
@section('title', 'Create New Message')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>New Message Form</h4>
        </div>
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show col-md-6" role="alert">
            <strong>Oops!</strong> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
        <form method="POST" action="{{ url('text-blasts/store') }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="title">Title</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title" value="{{ old('title') }}" placeholder="Enter message title" required>
                    @error('title')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="barangay">Barangay</label>
                    <select name="barangay" id="barangay" class="form-control @error('title') is-invalid @enderror" required>
                        <option value="" selected disabled>Select barangay</option>
                        <option value="all" {{ old('barangay') == 'all' ? 'selected' : '' }}>All</option>
                        @foreach($barangays as $barangay)
                        <option value="{{ $barangay }}" {{ old('barangay') == 'all' ? 'selected' : '' }}>{{ $barangay }}</option>
                        @endforeach
                    </select>
                    @error('barangay')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="message">Message</label>
                    <textarea name="message" id="message" class="form-control @error('message') is-invalid @enderror" rows="5" placeholder="Enter message content" required>{{ old('message') }}</textarea>
                    @error('message')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('text-blasts') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save and Send</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>

</script>
@endsection