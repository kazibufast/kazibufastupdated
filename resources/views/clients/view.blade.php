@extends('layouts.master')
@section('title', 'Client Details')

@section('content')
<div class="col-lg-3 mb-5">
    <div class="card">
        <div class="card-body">
                <a href="{{ url('clients/edit', $user->id) }}"><span class="fas fa-pencil-alt"></span> Edit Profile</a>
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
            <small class="text-muted p-t-30 db">Referred By</small>
            <h6>@if($user->referral) @if($user->referral->id == \Auth::user()->id) You @else {{ $user->referral->name }} @endif @endif</h6> 
            <small class="text-muted p-t-30 db">Added By</small>
            <h6>@if($user->adder) @if($user->adder->id == \Auth::user()->id) You @else {{ $user->adder->name }} @endif @endif</h6> 
            @if($user->approved_by)
            <small class="text-muted p-t-30 db">Approved By</small>
            <h6>{{ $user->approver->name }}</h6>
            <small class="text-muted p-t-30 db">Approved Date</small>
            <h6>{{ \Carbon\Carbon::parse($user->approved_date)->format('F d, Y') }}</h6> 
            @endif
            <small class="text-muted p-t-30 db">Address</small>
            <h6>{{ $user->street }}, {{ $user->barangay }}, {{ $user->town }}, {{ $user->province }}</h6>
            <div class="map-box">
                <iframe width="100%" height="200" frameborder="0" style="border:0" allowfullscreen src="https://maps.google.it/maps?q={{ $user->street }}, {{ $user->barangay }}, {{ $user->town }}, {{ $user->province }}&output=embed"></iframe>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-9 mb-5">
    <div class="card">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Subscription</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Billing Record</a>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active p-3" id="home" role="tabpanel" aria-labelledby="home-tab">
                <div class="white_box_tittle list_header">
                    <h4>Current Subscriptions</h4>
                </div>
                <div class="alert alert-info alert-dismissible fade show col-6" role="alert">
                    <strong>Info!</strong> Click account number to view subscription details.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>  
                @foreach($user->subscriptions as $subscription)
                    <div class="QA_section card mb-3 col-6">
                        <div class="card-body">
                            <table style="width: 100%;">
                                <tr>
                                    <td style="width: 40%;"><h5>Account No.:</h5></td>
                                    <td><h5 class="font-weight-bold"><a href="{{ url('subscriptions/view', $subscription->id) }}">{{ $subscription->subscription_id }}</h5></a></td>
                                </tr>
                                <tr>
                                    <td><h5>Plan:</h5></td>
                                    <td><h5 class="font-weight-bold">{{ $subscription->plan->name }}</h5></td>
                                </tr>
                                <tr>
                                    <td><h5>Status:</h5></td>
                                    <td>
                                        <h5 class="font-weight-bold 
                                            @if($subscription->status == 'active') text-success @endif
                                            @if($subscription->status == 'for-installation') text-secondary @endif
                                            @if($subscription->status == 'for-activation') text-primary @endif
                                            @if($subscription->status == 'pending') text-warning @endif
                                            @if($subscription->status == 'ended') text-danger @endif
                                        ">
                                            {{ ucfirst($subscription->status) }}
                                        </h5>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                @endforeach

                @if(!$user->subscriptions)
                    <div class="white_box_tittle list_header">
                        <h4><a href="{{ url('subscriptions/create') }}">Add Subscription</a></h4>
                    </div>
                @endif
            </div>
            <div class="tab-pane fade p-3" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="QA_section">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Account No.</th>
                                <th>Due Date</th>
                                <th>Payment Date</th>
                                <th>Amount Due</th>
                                <th>Amount Paid</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($user->billing as $k => $bill)
                                <tr>
                                    <td>{{ ++$k }}</td>
                                    <td><a href="{{ url('subscriptions/view', $bill->subscription->id) }}">{{ $bill->reference_number }}</a></td>
                                    <td>{{ \Carbon\Carbon::parse($bill->due_date)->format('F d, Y') }}</td>
                                    <td>{{ $bill->payment_date ? \Carbon\Carbon::parse($bill->payment_date)->format('F d, Y') : '' }}</td>
                                    <td>{{ number_format($bill->amount_due, 2) }}</td>
                                    <td>{{ $bill->amount_paid ? number_format($bill->amount_paid, 2) : '' }}</td>
                                    <td><span class="@if($bill->status == 'active') text-warning @else text-danger @endif">{{ ucfirst($bill->status) }}</span></td>
                                </tr>
                            @endforeach 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    
</script>
@endsection