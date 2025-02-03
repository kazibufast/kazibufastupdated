@extends('layouts.master')
@section('title', 'Update Profile')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Update Profile</h4>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show col-md-6" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        <form method="POST" action="{{ url('profile/update-profile', $user->id) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userName">Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="userName" placeholder="Enter user name" value="{{ old('name', $user->name) }}">
                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userAddress">Address</label>
                    <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" id="userAddress" placeholder="Enter user address" value="{{ old('address', $user->address) }}">
                    @error('address')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userEmail">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="userEmail" placeholder="Enter user email" value="{{ old('email', $user->email) }}">
                    @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userMobileNumber">Mobile Number</label>
                    <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" maxlength="11" name="mobile_number" id="userMobileNumber" placeholder="Enter user mobile number" value="{{ old('mobile_number', $user->mobile_number) }}">
                    @error('mobile_number')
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