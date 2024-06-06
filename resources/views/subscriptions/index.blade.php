@extends('layouts.master')
@section('title', 'Subscriptions')
@section('styles')
<style>
    .custom-badge-cancelled {
        background: #e67e22 !important;
        color: #fff !important;
    }
</style>
@endsection
@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>List Of Subscriptions ({{ $subscriptions->count() }})</h4>
                <br>
                <form action="" id="statusForm" class="d-flex align-items-center">
                    <select name="status" id="status" class="form-control">
                        <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="for-approval" {{ $status == 'for-approval' ? 'selected' : '' }}>For Approval</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="for-installation" {{ $status == 'for-installation' ? 'selected' : '' }}>For Installation</option>
                        <option value="for-activation" {{ $status == 'for-activation' ? 'selected' : '' }}>For Activation</option>
                        <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="ended" {{ $status == 'ended' ? 'selected' : '' }}>Ended</option>
                    </select>
                    <button type="button" id="exportSubscriptionsBtn" class="btn btn-success ml-2 d-flex align-items-center">
                        <i class="fas fa-file-excel"></i>  Export
                    </button>
                </form>
            </div>
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('subscriptions/create') }}" class="btn_1">Add New</a>
                </div>
            </div> 
        </div>

        <form action="{{ url('subscriptions/export') }}" method="post" style="display: none;" id="exportReportsForm">
            @csrf     
            <input type="text" name="status" value="{{ $status }}">
        </form>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        <div class="QA_table mb-5">
            <table class="table subscription_table">
                <thead>
                    <tr>
                        <th scope="col">Account #</th>
                        <th scope="col">Account Name</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Installation Address</th>
                        <th scope="col">{{ ($status == 'ended' ? 'ENDED DATE' : 'TRANSACTION DATE') }}</th>
                        <th scope="col">Referred By</th>
                        <th scope="col">Status</th>
                        @if(\Auth::user()->user_type == 'admin')
                        <th scope="col">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($subscriptions as $subscription)
                        <tr>
                            <th scope="row"> <a href="#" class="question_content"> {{ $subscription->subscription_id }}</a></th>
                            <td> <a href="#" class="question_content"> {{ $subscription->user->name }}</a></td>
                            <td>{{ $subscription->plan->name }}</td>
                            <td>{{ $subscription->installation_address }}</td>
                            <td>{{ ($status == 'ended' ? \Carbon\Carbon::parse($subscription->end_date)->format('F d, Y') : \Carbon\Carbon::parse($subscription->transaction_date)->format('F d, Y')) }}</td>
                            <td>@if($subscription->referral) @if($subscription->referral->id == \Auth::user()->id) You @else {{ $subscription->referral->name }} @endif @endif</td>
                            <td>
                                <span class="badge badge-pill 
                                    @if($subscription->status == 'active') badge-success @endif
                                    @if($subscription->status == 'for-installation') badge-secondary @endif
                                    @if($subscription->status == 'for-approval') badge-info @endif
                                    @if($subscription->status == 'for-activation') badge-primary @endif
                                    @if($subscription->status == 'pending') badge-warning text-white @endif
                                    @if($subscription->status == 'ended') badge-danger @endif
                                    @if($subscription->status == 'cancelled') custom-badge-cancelled @endif
                                ">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </td>
                            @if(\Auth::user()->user_type == 'admin')
                            <td>
                                <div class="btn-group dropup">
                                    <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ url('subscriptions/view', $subscription->id) }}">View</a>
                                        <a class="dropdown-item" href="{{ url('subscriptions/edit', $subscription->id) }}">Edit</a>
                                        @if($subscription->status == 'for-approval')
                                            <a class="dropdown-item btnApprove" data-id="{{ $subscription->id }}" data-name="{{ $subscription->subscription_id }}" data-token="{{ csrf_token() }}" href="#">Approve Subscription</a>
                                        @endif
                                        @if (in_array($subscription->status, ['pending', 'for-installation', 'for-activation']))
                                            <a class="dropdown-item btnCancel" data-id="{{ $subscription->id }}" data-name="{{ $subscription->subscription_id }}" data-token="{{ csrf_token() }}" href="#">Cancel</a>
                                        @endif
                                        @if($subscription->has_payment == 0 && auth()->user()->user_type == "admin" && env("DEFAULT_BRANCH") == 1)
                                            <a class="dropdown-item btnDelete" data-id="{{ $subscription->id }}" data-name="{{ $subscription->subscription_id }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            @endif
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
        if ($('.subscription_table').length) {
            $('.subscription_table').DataTable({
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
                ordering: false,
            });
        }

        $('.subscription_table').on('click','.btnCancel',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to cancel subscription " + name + "?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willCancel) => {
                if (willCancel){

                    $.ajax({
                        url: '/subscriptions/cancel/'+id,
                        type: 'GET',
                        // data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Subscription " + name + " cancelled successfully.",{
                            icon: "success",
                            timer: 2000
                            }).then(() => {

                                setTimeout(function(){ location.reload(1); }, 500); 
                            });
                        },
                    });
                }
            });
        });

        $('.subscription_table').on('click','.btnDelete',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to delete subscription " + name + "?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/subscriptions/destroy/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Subscription " + name + " deleted successfully.",{
                            icon: "success",
                            timer: 2000
                            }).then(() => {

                                setTimeout(function(){ location.reload(1); }, 500); 
                            });
                        },
                    });

                }
            });
        });

        $('.subscription_table').on('click','.btnApprove',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to approve this subscription " + name + "?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/subscriptions/approve-subscription/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Subscription " + name + " approved successfully.",{
                            icon: "success",
                            timer: 2000
                            }).then(() => {

                                setTimeout(function(){ location.reload(1); }, 500); 
                            });
                        },
                    });

                }
            });
        });

        $('#status').change(function(){
            $('#statusForm').submit();
        });

        $('#exportSubscriptionsBtn').click(function(){
            $('#exportReportsForm').submit();
        });
        
    });
</script>
@endsection