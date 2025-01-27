@extends('layouts.master')
@section('title', 'Plans')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>List Of Plans ({{ $plans->count() }})</h4>
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('plans/create') }}" class="btn_1">Add New</a>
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
            <table class="table plan_table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Description</th>
                        <th scope="col">Price</th>
                        <th scope="col">Added By</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plans as $plan)
                    <tr>
                        <th scope="row"> <a href="#" class="question_content"> {{ $plan->name }}</a></th>
                        <td>{{ $plan->description }}</td>
                        <td>{{ $plan->price }}</td>
                        <td>{{ optional($plan->adder)->name ?? 'Unknown' }}</td>
                        <td>
                            <span class="badge badge-pill 
                                @if($plan->status == '1') badge-success @endif
                                @if($plan->status == '0') badge-danger @endif
                            ">
                                {{ $plan->status == '1' ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group dropup">
                                <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ url('plans/edit', $plan->id) }}">Edit</a>
                                    <a class="dropdown-item btnDelete" data-id="{{ $plan->id }}" data-name="{{ $plan->name }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
                                    <a class="dropdown-item 
                                            @if($plan->status == '1') btnDeactivate @endif
                                            @if($plan->status == '0') btnActivate @endif
                                            " 
                                            data-id="{{ $plan->id }}" data-name="{{ $plan->name }}" data-token="{{ csrf_token() }}" href="#">{{ ($plan->status == '1' ? 'Deactivate' : 'Activate') }}</a>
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
        if ($('.plan_table').length) {
            $('.plan_table').DataTable({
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

        $('.plan_table').on('click','.btnDelete',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to delete " + name + " from plans?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/plans/destroy/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Plan " + name + " deleted successfully.",{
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

        $('.plan_table').on('click','.btnActivate',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to activate " + name + " plan?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/plans/activate/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Plan " + name + " activated successfully.",{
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

        $('.plan_table').on('click','.btnDeactivate',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to deactivate " + name + " plan?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/plans/deactivate/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Plan " + name + " deactivated successfully.",{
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