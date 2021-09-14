@extends('layouts.master')
@section('title', 'Create New Client')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>New Client Form</h4>
        </div>
        <form method="POST" action="{{ url('clients/store') }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientName">Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="clientName" placeholder="Enter client name" value="{{ old('name') }}">
                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientStreet">Street</label>
                    <input type="text" class="form-control @error('street') is-invalid @enderror" name="street" id="clientStreet" placeholder="Enter client street" value="{{ old('street') }}">
                    @error('street')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientBarangay">Barangay</label>
                    <input type="text" class="form-control @error('barangay') is-invalid @enderror" name="barangay" id="clientBarangay" placeholder="Enter client barangay" value="{{ old('barangay') }}">
                    @error('barangay')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientTown">Town</label>
                    <input type="text" readonly class="form-control @error('town') is-invalid @enderror" name="town" id="clientTown" placeholder="Enter client town" value="{{ old('town', env('DEFAULT_BRANCH') == 1 ? 'Tubigon' : 'San Miguel') }}">
                    @error('town')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientProvince">Province</label>
                    <input type="text" readonly class="form-control @error('province') is-invalid @enderror" name="province" id="clientProvince" placeholder="Enter client province" value="{{ old('province', 'Bohol') }}">
                    @error('province')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientEmail">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="clientEmail" placeholder="Enter client email" value="{{ old('email') }}">
                    @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientMobileNumber">Mobile Number</label>
                    <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" maxlength="11" name="mobile_number" id="clientMobileNumber" placeholder="Enter client mobile number" value="{{ old('mobile_number') }}">
                    @error('mobile_number')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientDateRegistered">Date Registered</label>
                    <input type="date" class="form-control @error('registration_date') is-invalid @enderror" name="registration_date" id="clientDateRegistered" value="{{ old('registration_date', \Carbon\Carbon::now()->toDateString()) }}">
                    @error('registration_date')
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
                            <option value="{{ $user->id }}" {{ old('referral') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('referral')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <p>An email will be sent to the client's email for his/her account credentials.</p>

            <a href="{{ url('clients') }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection