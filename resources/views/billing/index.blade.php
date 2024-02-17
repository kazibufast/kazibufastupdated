@extends('layouts.master')
@section('title', 'Billing')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>Billing ({{ number_format($billings->sum('amount_due'), 2) }})</h4>
                <br>
                <form action="" id="statusForm" class="row">
                    <div class="form-group col-md-4">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="unpaid" {{ $status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid" {{ $status == 'paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="from">From</label>
                        <input type="date" class="form-control" id="from" name="from" value="{{ $from }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="to">To</label>
                        <input type="date" class="form-control" name="to" id="to" value="{{ $to }}">
                    </div>
                </form>
            </div>
        </div>

        <form action="@if($status == 'paid') {{ url('billing/multi-print-all') }} @endif @if($status == 'unpaid') {{ url('billing/multi-print-billing-all') }} @endif" method="post" style="display: none;" id="printAllForm">
            @csrf     
            <input type="text" name="ids" value="{{ json_encode($billings->pluck('id')) }}">
        </form>

        <form class="QA_table mb-5" method="POST" action="@if($status == 'paid') {{ url('billing/multi-print') }} @endif @if($status == 'unpaid') {{ url('billing/multi-print-billing') }} @endif">
            @csrf
            <table class="table billing_table">
                <thead>
                    <tr>
                        <th style="width: 10px;"><input type="checkbox" class="checkall" name="checkall"></th>
                        {{-- <th scope="col">Billing ID</th> --}}
                        <th scope="col">Account #</th>
                        <th scope="col">Account Name</th>
                        <th scope="col">Installation Address</th>
                        <th scope="col">Contact Number</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Due Date</th>
                        <th scope="col">Amount Due</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($billings as $billing)
                        <tr>
                            <td><input type="checkbox" class="check_multiple" value="{{ $billing->id }}" name="ids[]"></td>
                            {{-- <td class="text-dark font-weight-bold">{{ $billing->id }}</td> --}}
                            <th scope="row"> <a href="{{ url('subscriptions/view', $billing->subscription->id) }}" class="question_content text-dark font-weight-bold"> {{ $billing->reference_number }}</a></th>
                            <td class="text-dark font-weight-bold">{{ $billing->user->name }}</td>
                            <td class="text-dark font-weight-bold">{{ $billing->subscription->installation_address }}</td>
                            <td class="text-dark font-weight-bold">{{ $billing->user->mobile_number }}</td>
                            <td class="text-dark font-weight-bold">{{ $billing->plan->name }}</td>
                            <td class="text-dark font-weight-bold">{{ \Carbon\Carbon::parse($billing->due_date)->format('F d, Y') }}</td>
                            <td class="text-dark font-weight-bold">{{ number_format($billing->amount_due, 2) }}</td>
                            <td>
                                <span class="badge badge-pill 
                                    @if($billing->status == 'paid') badge-success @endif
                                    @if($billing->status == 'unpaid') badge-info @endif
                                ">
                                    {{ ucfirst($billing->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group dropup">
                                    <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        @if($billing->status == 'unpaid' )
                                            <a href="{{ url('billing/pay', $billing->id) }}" class="dropdown-item">Pay</a>
                                            <a href="{{ url('billing/pay-disconnect', $billing->id) }}" class="dropdown-item">Disconnect </a>
                                        @elseif($billing->status == 'paid')
                                            <a href="{{ url('billing/view', $billing->id) }}" class="dropdown-item">View</a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary" id="printSubmit" hidden><i class="fa fa-print" ></i> Print Selected Billing Statement</button>
            <button type="button" class="btn btn-primary" id="printSubmitAll"><i class="fa fa-print" ></i> Print All Billing Statement</button>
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

        $('#status').change(function(){
            $('#statusForm').submit();
        });

        $('#from').change(function(){
            $('#statusForm').submit();
        });

        $('#to').change(function(){
            $('#statusForm').submit();
        });
        
        $('.billing_table').on('click', function(){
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

        $('#printSubmitAll').click(function(){
            $('#printAllForm').submit();
        });
    });
</script>
@endsection