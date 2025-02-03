@extends('layouts.master')
@section('title', 'Sales Reports')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>Sales Reports</h4>
                <br>
                <form action="" id="reportsTypeForm" class="row">
                    <div class="form-group {{ (auth()->user()->user_type == 'admin' ? 'col-md-3' : 'col-md-4') }}">
                        <label for="reports_type">Reports Type</label>
                        <select name="reports_type" id="reports_type" class="form-control">
                            <option value="in" {{ $reportsType == 'in' ? 'selected' : '' }}>Income</option>
                            <option value="out" {{ $reportsType == 'out' ? 'selected' : '' }}>Expenses</option>
                            {{-- <option value="profit sharing" {{ $reportsType == 'profit sharing' ? 'selected' : '' }}>Profit Sharing</option> --}}
                        </select>
                    </div>
                    @if (auth()->user()->user_type === 'admin')
                        <div class="form-group col-md-3">
                            <label for="from">From</label>
                            <input type="date" class="form-control" id="from" name="from" value="{{ $from }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="to">To</label>
                            <input type="date" class="form-control" name="to" id="to" value="{{ $to }}">
                        </div>
                    @endif
                    @if (auth()->user()->user_type === 'cashier')
                        <div class="form-group col-md-4">
                            <label for="from">Transaction Date</label>
                            <input type="date" class="form-control" id="transaction_date" name="transaction_date" value="{{ $transactionDate }}">
                        </div>
                    @endif
                    <div class="form-group c{{ (auth()->user()->user_type == 'admin' ? 'col-md-3' : 'col-md-4') }}">
                        <button type="button" class="btn btn-success" id="exportReports" style="margin-top: 28px;"><i class="fas fa-file-excel"></i> Export</button>
                    </div>
                </form>
            </div>
        </div>

        <form action="{{ url('reports/export') }}" method="post" style="display: none;" id="exportReportsForm">
            @csrf     
            <input type="text" name="reports_type" value="{{ $reportsType }}">
            @if (auth()->user()->user_type === 'cashier')
                <input type="text" name="transaction_date" value="{{ $transactionDate }}">
            @else
                <input type="text" name="from" value="{{ $from }}">
                <input type="text" name="to" value="{{ $to }}">
            @endif
        </form>

        <form class="QA_table mb-5" method="POST" action="@if($reportsType == 'paid') {{ url('billing/multi-print') }} @endif @if($reportsType == 'unpaid') {{ url('billing/multi-print-billing') }} @endif">
            @csrf
            <table class="table billing_table">
                <thead>
                    <tr>
                        <th scope="col">Transaction Date</th>
                        <th scope="col">Particulars</th>
                        <th scope="col">Notes</th>
                        <th scope="col">Payment Date</th>
                        <th scope="col">Process By</th>
                        <th scope="col">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportsData as $reportData)
                        <tr>
                            <td class="text-dark font-weight-bold">{{ \Carbon\Carbon::parse($reportData->created_at)->format('F d, Y') }}</td>
                            <td class="text-dark font-weight-bold">{{ $reportData->details }}</td>
                            <td class="text-dark font-weight-bold">{{ $reportData->notes }}</td>
                            <td class="text-dark font-weight-bold">{{ \Carbon\Carbon::parse($reportData->date)->format('F d, Y') }}</td>
                            <td class="text-dark font-weight-bold">{{ $reportData->transactor->name }}</td>
                            <td class="text-dark font-weight-bold">{{ ($reportsType == "in" ? number_format($reportData->debit_amount, 2) : number_format($reportData->credit_amount, 2)) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        if ($('.billing_table').length) {
            $('.billing_table').DataTable({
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

        $('#reports_type').change(function(){
            $('#reportsTypeForm').submit();
        });

        $('#from').change(function(){
            $('#reportsTypeForm').submit();
        });

        $('#to').change(function(){
            $('#reportsTypeForm').submit();
        });

        $('#transaction_date').change(function(){
            $('#reportsTypeForm').submit();
        });
        
        $('#exportReports').click(function(){
            $('#exportReportsForm').submit();
        });
    });
</script>
@endsection