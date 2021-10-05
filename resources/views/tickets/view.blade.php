@extends('layouts.master')
@section('title', 'View Ticket')

@section('content')
<div class="col-4">
    <div class="QA_section card mb-4">
        <div class="card-body">
            <div class="white_box_tittle list_header">
                <h4>Ticket Details </h4>
            </div>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>Info!</strong> Click blue texts to view details.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div> 
            <table style="width: 100%;" class="mb-4">
                <tr>
                    <td style="width: 40%;"><h5>Ticket No.:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $ticket->ticket_number }}</h5></td>
                </tr>
                <tr>
                    <td style="width: 40%;"><h5>Account No.:</h5></td>
                    <td><h5 class="font-weight-bold"><a href="{{ url('subscriptions/view', $subscription->id) }}">{{ $subscription->subscription_id }}</a></h5></td>
                </tr>
                <tr>
                    <td><h5>Account Name:</h5></td>
                    <td><h5 class="font-weight-bold"><a href="{{ url('clients/view', $subscription->user->id) }}">{{ $subscription->user->name }}</a></h5></td>
                </tr>
                <tr> 
                    <td><h5>Plan:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->plan->name }}</h5></td>
                </tr>
            </table>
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
    <div class="QA_section card">
        <div class="card-body">
            <h5>Ticket Number: <span class="font-weight-bold">{{ $ticket->ticket_number }}</span></h5>
            <h5>Date and Time: <span class="font-weight-bold">{{ \Carbon\Carbon::parse($ticket->created_at)->format('F d, Y') }}</span></h5>
            <hr>
            <h5>From Email: <span class="font-weight-bold">{{ $ticket->from_email }}</span></h5>
            <h5>Mobile Number: <span class="font-weight-bold">{{ $ticket->mobile_number }}</span></h5>
            <hr>
            <h5>Subject: <span class="font-weight-bold">{{ $ticket->subject }}</span></h5>
            <hr>
            <h4>Body:</h4>
            <h4>{{ $ticket->body }}</h4>
            <hr>
            <a href="mailto:{{ $ticket->from_email }}" class="btn btn-primary">Reply Mail</a>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        
        
    });
</script>
@endsection