@extends('layouts.master')
@section('title', 'Update User')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Update User Form</h4>
        </div>
        <form method="POST" action="{{ url('users/update', $user->id) }}" class="mb-5">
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
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userUserType">Position</label>
                    <select class="form-control @error('user_type') is-invalid @enderror" name="user_type" id="userUserType">
                        <option value="" selected disabled>Select position</option>
                        <option value="admin" {{ old('user_type', $user->user_type) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="cashier" {{ old('user_type', $user->user_type) == 'cashier' ? 'selected' : '' }}>Cashier</option>
                        <option value="sales" {{ old('user_type', $user->user_type) == 'sales' ? 'selected' : '' }}>Sales</option>
                        <option value="tech_support" {{ old('user_type', $user->user_type) == 'tech_support' ? 'selected' : '' }}>Tech Support</option>
                        <!-- <option value="agent" {{ old('user_type', $user->user_type) == 'agent' ? 'selected' : '' }}>Agent</option> -->
                    </select>
                    @error('user_type')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="userDateRegistered">Date Registered</label>
                    <input type="date" class="form-control @error('registration_date') is-invalid @enderror" name="registration_date" id="userDateRegistered" value="{{ old('registration_date', $user->registration_date) }}">
                    @error('registration_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <a href="{{ url('users') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection