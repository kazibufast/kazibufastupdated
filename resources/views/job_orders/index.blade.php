@extends('layouts.master')
@section('title', 'Job Orders')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>List Of Job Orders ({{ $job_orders->count() }})</h4>
                <br>
                <form action="" id="statusForm">
                    <select name="status" id="status" class="form-control">
                        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Installed</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="for-installation" {{ $status == 'for-installation' ? 'selected' : '' }}>For Installation</option>
                        <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="ended" {{ $status == 'ended' ? 'selected' : '' }}>Ended</option>
                    </select>
                </form>
            </div> 
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('job-orders/choose-subscription') }}" class="btn_1">Add New</a>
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

        <form class="QA_table mb-5" method="POST" action="{{ url('job-orders/multi-print') }}"> 
            @csrf
            <table class="table job_order_table">
                <thead>
                    <tr>
                        <th style="width: 10px;"><input type="checkbox" class="checkall" name="checkall"></th>
                        <th scope="col">Account #</th>
                        <th scope="col">Account Name</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Application Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($job_orders as $job_order)
                        <tr>
                            <td><input type="checkbox" class="check_multiple" value="{{ $job_order->id }}" name="ids[]"></td>
                            <th scope="row"> <a href="#" class="question_content"> {{ $job_order->subscription->subscription_id }}</a></th>
                            <td> <a href="#" class="question_content"> {{ $job_order->subscription->user->name }}</a></td>
                            <td>{{ $job_order->subscription->plan->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($job_order->transaction_date)->format('F d, Y') }}</td>
                            <td>
                                <span class="badge badge-pill 
                                    @if($job_order->status == 'for-activation') badge-primary @endif
                                    @if($job_order->status == 'installed') badge-success @endif
                                    @if($job_order->status == 'for-installation') badge-secondary @endif
                                    @if($job_order->status == 'pending') badge-warning @endif
                                    @if($job_order->status == 'ended') badge-danger @endif
                                ">
                                    {{ ucfirst($job_order->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group dropup">
                                    <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ url('job-orders/view', $job_order->id) }}">View</a>
                                        <a class="dropdown-item" href="{{ url('job-orders/edit', $job_order->id) }}">Edit</a>
                                        @if($job_order->status != 'installed')
                                        <a class="dropdown-item btnDelete" data-id="{{ $job_order->id }}" data-name="{{ $job_order->subscription->subscription_id }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="btn btn-primary" id="printSubmit" hidden><i class="fa fa-print" ></i> Print</button>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        if ($('.job_order_table').length) {
            $('.job_order_table').DataTable({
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

        $('.job_order_table').on('click','.btnDelete',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to delete the job order of " + name + "?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/job-orders/destroy/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Job order of " + name + " deleted successfully.",{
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

        $('.job_order_table').on('click', function(){
            var count = $('input[name="ids[]"]:checked').length;

            if(count > 0){
                $('#printSubmit').removeAttr('hidden');
            }else{
                $('#printSubmit').attr('hidden', true);
            }
        });

        $('.checkall').click(function(event) {   
            if(this.checked) {
                // Iterate each checkbox
                $(':checkbox').each(function() {
                    this.checked = true;                        
                });
            } else {
                $(':checkbox').each(function() {
                    this.checked = false;                       
                });
            }
        });
        
    });
</script>
@endsection