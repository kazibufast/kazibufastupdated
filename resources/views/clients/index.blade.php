@extends('layouts.master')
@section('title', 'Clients')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>List Of Clients ({{ $clients->count() }})</h4>
                <br>
                <form action="" id="statusForm">
                    <select name="status" id="status" class="form-control">
                        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Active</option>
                        {{-- <option value="for-approval" {{ $status == 'for-approval' ? 'selected' : '' }}>For Approval</option> --}}
                        <option value="inactive" {{ $status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </form>
            </div>
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('clients/create') }}" class="btn_1">Add New</a>
                </div>
            </div> 
        </div>


        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        <div class="QA_table mb-5">
            <table class="table client_table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Address</th>
                        <th scope="col">Email</th>
                        <th scope="col">Mobile Number</th>
                        <th scope="col">Date Registered</th>
                        <th scope="col">Referred By</th>
                        <th scope="col">Status</th>
                        @if(\Auth::user()->user_type == 'admin')
                        <th scope="col">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr>
                        <th scope="row"> <a href="#" class="question_content"> {{ $client->name }}</a></th>
                        <td>{{ $client->street }}, {{ $client->barangay }}, {{ $client->town }}, {{ $client->province }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->mobile_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($client->registration_date)->format('F d, Y') }}</td>
                        <td>@if($client->referral) @if($client->referral->id == \Auth::user()->id) You @else {{ $client->referral->name }} @endif @endif</td>
                        <td>
                            <span class="badge badge-pill 
                                @if($client->status == 'active') badge-success @endif
                                @if($client->status == 'for-approval') badge-info @endif
                                @if($client->status == 'inactive') badge-danger @endif
                            ">
                                {{ ucfirst($client->status) }}
                            </span>
                        </td>
                        @if(\Auth::user()->user_type == 'admin')
                        <td>
                            <div class="btn-group dropup">
                                <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ url('clients/view', $client->id) }}">View</a>
                                    <a class="dropdown-item" href="{{ url('clients/edit', $client->id) }}">Edit</a>
                                        {{-- <a class="dropdown-item btnApproval" data-id="{{ $client->id }}" data-name="{{ $client->name }}" data-token="{{ csrf_token() }}" href="#">Approve Client</a> --}}
                                    <a class="dropdown-item btnResetPassword" data-id="{{ $client->id }}" data-name="{{ $client->name }}" data-token="{{ csrf_token() }}" href="#">Reset Password</a>
                                    <a class="dropdown-item btnDelete" data-id="{{ $client->id }}" data-name="{{ $client->name }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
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
        if ($('.client_table').length) {
            $('.client_table').DataTable({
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

        $('#status').change(function(){
            $('#statusForm').submit();
        });

        $('.client_table').on('click','.btnDelete',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to delete " + name + " from clients?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/clients/destroy/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Client " + name + " deleted successfully.",{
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

        $('.client_table').on('click','.btnResetPassword',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to reset the password of " + name + "?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/clients/reset-password/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Client " + name + " password reset successful.",{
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

        $('.client_table').on('click','.btnApproval',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to approve " + name + "?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/clients/approve-client/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Client " + name + " approved successfully.",{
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
    });
</script>
@endsection