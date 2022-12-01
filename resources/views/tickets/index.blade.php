@extends('layouts.master')
@section('title', 'Subscriptions')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>Tickets</h4>
            </div> 
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('tickets/create') }}" class="btn_1">Add Ticket</a>
                </div>
            </div> 
        </div>


        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Oops!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        <div class="QA_table mb-5">
            <table class="table ticket_table">
                <thead>
                    <tr>
                        <th scope="col">Ticket #</th>
                        <th scope="col">Subscription ID</th>
                        <th scope="col">Client</th>
                        <th scope="col">Date & Time</th>
                        <th scope="col">Subject</th>
                        @if(\Auth::user()->user_type == 'admin')
                        <th scope="col">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                        <tr class="@if($ticket->is_read_by_staff == 0) bg-primary @endif">
                            <td class="@if($ticket->is_read_by_staff == 0) text-white @endif">{{ $ticket->ticket_number }}</td>
                            <td class="@if($ticket->is_read_by_staff == 0) text-white @endif"><a class="@if($ticket->is_read_by_staff == 0) text-white @endif" @if($ticket->subscription) href="{{ url('subscriptions/view', $ticket->subscription->id) }}" @endif>{{ $ticket->subscription->subscription_id }}</a></td>
                            <td class="@if($ticket->is_read_by_staff == 0) text-white @endif">@if($ticket->subscription) @if($ticket->subscription->user)<a  class="@if($ticket->is_read_by_staff == 0) text-white @endif" href="{{ url('clients/view', $ticket->subscription->user->id) }}">{{ $ticket->subscription->user->name }}</a>@endif @endif</td>
                            <td class="@if($ticket->is_read_by_staff == 0) text-white @endif">{{ \Carbon\Carbon::parse($ticket->created_at)->format('F d, Y H:i A') }}</td>
                            <td class="@if($ticket->is_read_by_staff == 0) text-white @endif">{{ $ticket->subject }}</td>
                            <td><a href="{{ url('tickets/view', $ticket->id) }}" class="btn btn-primary text-white">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        if ($('.ticket_table').length) {
            $('.ticket_table').DataTable({
                bLengthChange: false,
                "bDestroy": true,
                language: {
                    search: "<i class='ti-search'></i>",
                    searchPlaceholder: 'Quick Search',
                    paginate: {
                        next: "<i class='ti-arrow-right'></i>",
                        previous: "<i class='ti-arrow-left'></i>"
                    }
                },
                columnDefs: [{
                    visible: false
                }],
                responsive: true,
                searching: true,
            });
        }
        
    });
</script>
@endsection