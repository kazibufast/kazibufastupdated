@extends('layouts.master')
@section('title', 'User Details')

@section('content')
<div class="col-lg-3 mb-5">
    <div class="card">
        <div class="card-body">
            @if (env('DEFAULT_BRANCH') == '1')
                <a href="{{ url('users/edit', $user->id) }}"><span class="fas fa-pencil-alt"></span> Edit Profile</a>
            @endif
            <center class="m-t-30 mt-3"> 
                <img src="{{ asset('img/client_img.png') }}" class="rounded-circle" width="150" />
                
                <h4 class="card-title m-t-10 mt-3">{{ $user->name }}</h4>
                <h5 class="card-subtitle">{{ strtoupper(str_replace("_", " ", $user->user_type)) }} </h5>
            </center>
        </div>
        <div>
            <hr> </div>
        <div class="card-body"> 
            <small class="text-muted">Email Address </small>
            <h6><a  class="text-dark" href="mailto:{{ $user->email }}">{{ $user->email }}</a></h6> 
            <small class="text-muted p-t-30 db">Contact Number</small>
            <h6>{{ $user->mobile_number }}</h6> 
            <small class="text-muted p-t-30 db">Registration Date</small>
            <h6>{{ \Carbon\Carbon::parse($user->registration_date)->format('F d, Y') }}</h6> 
            <small class="text-muted p-t-30 db">Added By</small>
            <h6>{{ $user->adder ? $user->adder->name : '' }}</h6> 
            <small class="text-muted p-t-30 db">Address</small>
            <h6>{{ $user->address }}</h6>
            <div class="map-box">
                <iframe width="100%" height="200" frameborder="0" style="border:0" allowfullscreen src="https://maps.google.it/maps?q={{ $user->address }}&output=embed"></iframe>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-9 mb-5">
    <!-- <div class="card">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Subscription</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Billing Record</a>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">...</div>
            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">...</div>
        </div>
    </div> -->
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection