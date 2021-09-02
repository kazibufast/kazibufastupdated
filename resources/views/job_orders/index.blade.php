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
                        <option value="active" {{ $status == 'installed' ? 'selected' : '' }}>Installed</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="for-installation" {{ $status == 'for-installation' ? 'selected' : '' }}>For Installation</option>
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

        <div class="QA_table mb-5">
            <table class="table job_order_table">
                <thead>
                    <tr>
                        <th scope="col">Account #</th>
                        <th scope="col">Client</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Application Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($job_orders as $job_order)
                        <tr>
                            <th scope="row"> <a href="#" class="question_content"> {{ $job_order->subscription->subscription_id }}</a></th>
                            <th scope="row"> <a href="#" class="question_content"> {{ $job_order->subscription->user->name }}</a></th>
                            <td>{{ $job_order->subscription->plan->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($job_order->transaction_date)->format('F d, Y') }}</td>
                            <td>
                                <span class="badge badge-pill 
                                    @if($job_order->status == 'for-activation') badge-primary @endif
                                    @if($job_order->status == 'active') badge-success @endif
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
        
    });
</script>
@endsection