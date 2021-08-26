@extends('layouts.master')
@section('title', 'Subscriptions')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>List Of Subscriptions ({{ $subscriptions->count() }})</h4>
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('subscriptions/create') }}" class="btn_1">Add New</a>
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
            <table class="table subscription_table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Client</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Date Started</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subscriptions as $subscription)
                        <tr>
                            <th scope="row"> <a href="#" class="question_content"> {{ $subscription->subscription_id }}</a></th>
                            <th scope="row"> <a href="#" class="question_content"> {{ $subscription->user->name }}</a></th>
                            <td>{{ $subscription->plan->name }}</td>
                            <td>{{ $subscription->start_date }}</td>
                            <td><span class="badge badge-pill @if($subscription->status == 'active') badge-warning @else badge-danger @endif">{{ ucfirst($subscription->status) }}</span></td>
                            <td>
                                <div class="btn-group dropup">
                                    <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ url('subscriptions/view', $subscription->id) }}">View</a>
                                        <a class="dropdown-item" href="{{ url('subscriptions/edit', $subscription->id) }}">Edit</a>
                                        @if($subscription->has_payment == 0)
                                            <a class="dropdown-item btnDelete" data-id="{{ $subscription->id }}" data-name="{{ $subscription->subscription_id }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
                                        @endif
                                    </div>
                                </div>
                            </td>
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
            });
        }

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
        
    });
</script>
@endsection