@extends('layouts.master')
@section('title', 'Subscription Details')

@section('content')
<div class="col-4">
    <div class="QA_section card mb-4">
        <div class="card-body">
            <div class="white_box_tittle list_header">
                <h4>Subscription Details </h4>
            </div>
            <table style="width: 100%;" class="mb-4">
                <tr>
                    <td><h5>Account No.:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->subscription_id }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Client Name:</h5></td>
                    <td><h5 class="font-weight-bold"><a href="{{ url('clients/view', $subscription->user->id) }}">{{ $subscription->user->name }}</a></h5></td>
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
                            @if($subscription->status == 'pending') text-warning @endif
                            @if($subscription->status == 'ended') text-danger @endif
                        ">
                            {{ ucfirst($subscription->status) }}
                        </h5>
                    </td>
                </tr>
                <tr>
                    <td><h5>Date Started:</h5></td>
                    <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($subscription->start_date)->format('F d, Y') }}</h5></td>
                </tr>
                @if($subscription->status != 'active')
                <tr>
                    <td><h5>Date Ended:</h5></td>
                    <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($subscription->end_date)->format('F d, Y') }}</h5></td>
                </tr>
                @endif
                <tr>
                    <td><h5>Added By:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->adder->name }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Referred By:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->referral->name }}</h5></td>
                </tr>
            </table>
            @if(!$subscription->job_order)
                <a href="{{ url('job-orders/create', $subscription->id) }}" class="btn btn-primary">Create Job Order</a>
            @endif
        </div>
    </div>
</div>
<div class="col-8">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>  
    @endif
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Billing </h4>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Due Date</th>
                    <th>Payment Date</th>
                    <th>Amount Due</th>
                    <th>Amount Paid</th>
                    <th>Balance</th>
                    @if($subscription->status == 'active')
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($subscription->billing as $k => $bill)
                    <tr>
                        <td>{{ ++$k }}</td>
                        <td>{{ \Carbon\Carbon::parse($bill->due_date)->format('F d, Y') }}</td>
                        <td>{{ $bill->payment_date ? \Carbon\Carbon::parse($bill->payment_date)->format('F d, Y') : '' }}</td>
                        <td>{{ number_format($bill->amount_due, 2) }}</td>
                        <td>{{ $bill->amount_paid ? number_format($bill->amount_paid, 2) : '' }}</td>
                        <td>{{ number_format($bill->balance, 2) }}</td>

                        @if($subscription->status == 'active')
                            <td>
                                @if($bill->status == 'unpaid')
                                    <a href="{{ url('billing/pay', $bill->id) }}" class="btn btn-warning btn-sm round">Pay </a>
                                @else
                                    <a href="{{ url('billing/invoice', $bill->id) }}" class="btn btn-success btn-sm round">Invoice </a>
                                @endif
                            </td>
                        @endif
                    </tr>
                @endforeach 
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        
        
    });
</script>
@endsection