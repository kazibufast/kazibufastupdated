@extends('layouts.master')
@section('title', 'Cash Flow')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>Cash Flow</h4>
            </div> 
            <div class="box_right d-flex lms_block">
                <div class="add_button ml-10">
                    <a href="{{ url('cashflow/create') }}" class="btn_1">Add Transaction</a>
                </div>
            </div> 
        </div>

        <form action="" id="dateForm" class="mb-5">
            <div class="form-row">
                @if (auth()->user()->user_type === 'admin')
                    <div class="form-group col-md-2">
                        <label for="fromDate">Transaction Date From</label>
                        <input type="date" class="form-control" name="from" id="fromDate" value="{{ $from }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label for="toDate">Transaction Date To</label>
                        <input type="date" class="form-control" name="to" id="toDate" value="{{ $to }}">
                    </div>
                @endif
                @if (auth()->user()->user_type === 'cashier')
                    <div class="form-group col-md-2">
                        <label for="transactionDate">Transaction Date</label>
                        <input type="date" class="form-control" name="transaction_date" id="transactionDate" value="{{ $transactionDate }}">
                    </div>
                @endif
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>  
        @endif

        @if (auth()->user()->user_type === 'admin')
            <h5>Beginning Balance: <span class="font-weight-bold">{{ number_format($beginning_balance, 2) }} </span></h5>
            <h5>Ending Balance: <span class="font-weight-bold">{{ number_format($ending_balance, 2) }}</span></h5>
        @endif
        <div class="QA_table mb-5 mt-5">
            <table class="table cashflow_table">
                <thead>
                    <tr>
                        <th scope="col">Transaction Date</th>
                        <th scope="col">Ref No.</th>
                        <th scope="col">Transaction Details</th>
                        <th scope="col">Payment Date</th>
                        <th scope="col">Transacted By</th>
                        <th scope="col">Cash In</th>
                        <th scope="col">Cash Out</th>
                        <th scope="col">Ending Balance</th>
                        <th scope="col">Notes</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cashflows as $cashflow)
                        <tr>
                            <th scope="row"> <a href="#" class="question_content">{{ \Carbon\Carbon::parse($cashflow->created_at)->format('F d, Y') }}</a></th>
                            <td class="text-dark">{{ $cashflow->reference_number }}</td>
                            <td class="text-dark">{{ $cashflow->details }}</td>
                            <th scope="row"> <a href="#" class="question_content">{{ \Carbon\Carbon::parse($cashflow->date)->format('F d, Y') }}</a></th>
                            <td class="text-dark">{{ $cashflow->transactor->name }}</td>
                            <td class="text-dark">@if($cashflow->type == 'in') {{ number_format($cashflow->debit_amount, 2) }} @else - @endif</td>
                            <td class="text-dark">@if($cashflow->type == 'out') ({{ number_format($cashflow->credit_amount, 2) }}) @else - @endif</td>

                            @if($cashflow->type == 'in')
                                @php $beginning_balance += $cashflow->debit_amount; @endphp
                            @else
                                @php $beginning_balance -= $cashflow->credit_amount; @endphp
                            @endif

                            <td class="text-dark">{{ number_format($beginning_balance, 2) }}</td>
                            <td class="text-dark">{{ $cashflow->notes }}</td>
                            <td>
                                <div class="btn-group dropup">
                                    <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ url('cashflow/view', $cashflow->id) }}">View</a>
                                        @if (env("DEFAULT_BRANCH") == 1 && auth()->user()->user_type == "admin")
                                            <a class="dropdown-item" href="{{ url('cashflow/edit', $cashflow->id) }}">Edit</a>
                                            <a class="dropdown-item btnDelete" data-id="{{ $cashflow->id }}" data-name="{{ $cashflow->details }}" data-token="{{ csrf_token() }}" href="#">Delete</a>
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
        $('#fromDate').change(function(){
            $('#dateForm').submit();
        });

        $('#toDate').change(function(){
            $('#dateForm').submit();
        });

        $('#transactionDate').change(function(){
            $('#dateForm').submit();
        });
        
        if ($('.cashflow_table').length) {
            $('.cashflow_table').DataTable({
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

        $('.cashflow_table').on('click','.btnDelete',function(){

            var id      = $(this).data('id');
            var token   = $(this).data("token");
            var name    = $(this).data("name");

            swal({
                text: "Are you sure you want to delete this transaction?",
                icon: "warning",
                buttons: ["Cancel", "Yes"],
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete){

                    $.ajax({
                        url: '/cashflow/destroy/'+id,
                        type: 'POST',
                        data:{_method: 'post', _token:token, id: id},
                        success: function(){
                            swal("Transaction deleted successfully.",{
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