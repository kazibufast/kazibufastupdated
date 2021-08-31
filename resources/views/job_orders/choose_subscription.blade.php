@extends('layouts.master')
@section('title', 'Choose Subscription')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>List Of Pending Subscriptions ({{ $subscriptions->count() }})</h4>
            </div> 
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
                        <th scope="col">Account #</th>
                        <th scope="col">Client</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Transaction Date</th>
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
                            <td>{{ \Carbon\Carbon::parse($subscription->transaction_date)->format('F d, Y') }}</td>
                            <td>
                                <span class="badge badge-pill 
                                    @if($subscription->status == 'active') badge-success @endif
                                    @if($subscription->status == 'for-installation') badge-secondary @endif
                                    @if($subscription->status == 'pending') badge-warning @endif
                                    @if($subscription->status == 'ended') badge-danger @endif
                                ">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ url('job-orders/create', $subscription->id) }}" class="btn btn-primary text-white">Create Job Order</a>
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

    });
</script>
@endsection