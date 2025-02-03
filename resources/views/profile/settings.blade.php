@extends('layouts.master')
@section('title', 'Update Password')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Update Password</h4>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show col-md-6" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        @if(session('wrong_password'))
            <div class="alert alert-danger alert-dismissible fade show col-md-6" role="alert">
                <strong>Oops!</strong> {{ session('wrong_password') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        <form method="POST" action="{{ url('profile/update-settings', $user->id) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="currentPassword">Current Password</label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" name="current_password" id="currentPassword" placeholder="Enter current password" value="{{ old('current_password') }}">
                    @error('current_password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="newPassword">New Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="newPassword" placeholder="Enter new password" value="{{ old('password') }}">
                    @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" id="confirmPassword" placeholder="Re-enter new password" value="{{ old('password_confirmation') }}">
                    @error('password_confirmation')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ (auth()->user()->user_type == 'admin' ? url('/') : url('/billing')) }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection