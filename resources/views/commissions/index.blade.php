@extends('layouts.master')
@section('title', 'Commissions')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>List Of Commissions ({{ number_format($commissions->sum('amount'), 2) }})</h4>
                <br>
                <form action="" id="statusForm">
                    <select name="status" id="status" class="form-control">
                        <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="unpaid" {{ $status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="paid" {{ $status == 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </form>
            </div> 
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('commissions/create') }}" class="btn_1">Add New</a>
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
            @csrf
            <table class="table commissions_table">
                <thead>
                    <tr>
                        <th scope="col">Agent</th>
                        <th scope="col">Subscription</th>
                        <th scope="col">Type</th>
                        <th scope="col">Payment Date</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($commissions as $commission)
                        <tr>
                            <td> <a href="#" class="question_content"> {{ $commission->user->name }}</a></td>
                            <td><a href="{{ url('subscriptions/view', $commission->subscription->id) }}">{{ $commission->subscription->subscription_id }}</a></td>
                            <td>{{ ucfirst($commission->type) }}</td>
                            <td>@if($commission->payment_date) {{ \Carbon\Carbon::parse($commission->payment_date)->format('F d, Y') }} @endif</td>
                            <td>{{ number_format($commission->amount, 2) }}</td>
                            <td>
                                <span class="badge badge-pill 
                                    @if($commission->status == 'paid') badge-success @endif
                                    @if($commission->status == 'unpaid') badge-warning @endif
                                ">
                                    {{ ucfirst($commission->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group dropup">
                                    <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ url('commissions/edit', $commission->id) }}">Edit</a>
                                        <a class="dropdown-item btnDelete" data-id="{{ $commission->id }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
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
        if ($('.commissions_table').length) {
            $('.commissions_table').DataTable({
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

        $('.commissions_table').on('click','.btnDelete',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");

            swal({
                text: "Are you sure you want to delete this commission?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/commissions/destroy/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Commission deleted successfully.",{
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