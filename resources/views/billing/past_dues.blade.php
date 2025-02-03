@extends('layouts.master')
@section('title', 'Dues before ' . \Carbon\Carbon::now()->format('F d, Y'))

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <div class="box_left lms_block">
                <h4>Dues before {{ \Carbon\Carbon::now()->format('F d, Y') }} 
                    @if (auth()->user()->user_type === 'admin')
                        ({{ number_format($billings->sum('amount_due'), 2) }})
                    @endif
                </h4>
                <br>
            </div>
        </div>

        <form action="{{ url('billing/multi-print-billing-all') }}" method="post" style="display: none;" id="printAllForm">
            @csrf     
            <input type="text" name="ids" value="{{ json_encode($billings->pluck('id')) }}">
        </form>

        <form class="QA_table mb-5" method="POST" action="{{ url('billing/multi-print-billing') }}">
            @csrf
            <table class="table billing_table">
                <thead>
                    <tr>
                        <th style="width: 10px;"><input type="checkbox" class="checkall" name="checkall"></th>
                        <th scope="col">Account #</th>
                        <th scope="col">Account Name</th>
                        @if (env('DEFAULT_BRANCH') == 1)
                            <th scope="col">Installation Address</th>
                        @endif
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
                            <th scope="row"> <a href="{{ url('subscriptions/view', $billing->subscription_id) }}" class="question_content text-dark font-weight-bold"> {{ $billing->subscription->subscription_id }}</a></th>
                            <td class="text-dark font-weight-bold">{{ $billing->subscription->user->name }}</td>
                            @if (env('DEFAULT_BRANCH') == 1)
                                <td class="text-dark font-weight-bold">{{ $billing->subscription->installation_address }}</td>
                            @endif
                            <td class="text-dark font-weight-bold">{{ $billing->subscription->plan->name }}</td>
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

                            <td class="text-dark">
                                @if($billing->status == 'unpaid' )
                                    <a href="{{ url('billing/pay', $billing->id) }}" class="btn btn-primary text-white">Pay</a>
                                    <a href="{{ url('billing/pay-disconnect', $billing->id) }}" class="btn btn-danger text-white">Disconnect </a>
                                @elseif($billing->status == 'paid')
                                    <a href="{{ url('billing/view', $billing->id) }}" class="btn btn-secondary text-white">View</a>
                                @endif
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