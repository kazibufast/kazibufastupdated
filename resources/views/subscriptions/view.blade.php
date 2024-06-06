@extends('layouts.master')
@section('title', 'Subscription Details')
@section('styles')
<style>
    .custom-status-cancelled {
        color: #e67e22 !important;
    }
</style>
@endsection
@section('content')
<div class="col-4">
    <div class="QA_section card mb-4">
        <div class="card-body">
            <div class="white_box_tittle list_header">
                <h4>Subscription Details </h4>
                <a href="{{ url('subscriptions/edit', $subscription->id) }}">Edit Subscription</a>
            </div>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>Info!</strong> Click blue texts to view details.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div> 
            <table style="width: 100%;" class="mb-4">
                <tr>
                    <td><h5>Account No.:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->subscription_id }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Account Name:</h5></td>
                    <td><h5 class="font-weight-bold"><a href="{{ url('clients/view', $subscription->user->id) }}">{{ $subscription->user->name }}</a></h5></td>
                </tr>
                <tr> 
                    <td><h5>Plan:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->plan->name }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Status:</h5></td>
                    <td>
                        <h5 class="font-weight-bold 
                            @if($subscription->status == 'active') text-success @endif
                            @if($subscription->status == 'for-installation') text-secondary @endif
                            @if($subscription->status == 'for-activation') text-primary @endif
                            @if($subscription->status == 'pending') text-warning @endif
                            @if($subscription->status == 'ended') text-danger @endif
                            @if($subscription->status == 'cancelled') custom-status-cancelled @endif
                        ">
                            {{ ucfirst($subscription->status) }}
                        </h5>
                    </td>
                </tr>
                <tr>
                    <td><h5>Transaction Date:</h5></td>
                    <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($subscription->transaction_date)->format('F d, Y') }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Installation Address:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->installation_address }}</h5></td>
                </tr>
                @if($subscription->start_date)
                <tr>
                    <td><h5>Date Started:</h5></td>
                    <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($subscription->start_date)->format('F d, Y') }}</h5></td>
                </tr>
                @endif
                @if($subscription->end_date)
                <tr>
                    <td><h5>Date Ended:</h5></td>
                    <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($subscription->end_date)->format('F d, Y') }}</h5></td>
                </tr>
                @endif
                <tr>
                    <td><h5>Referred By:</h5></td>
                    <td><h5 class="font-weight-bold">@if($subscription->referral) @if($subscription->referral->id == \Auth::user()->id) You @else {{ $subscription->referral->name }} @endif @endif</h5></td>
                </tr>
                <tr>
                    <td><h5>Added By:</h5></td>
                    <td><h5 class="font-weight-bold">@if($subscription->adder) @if($subscription->adder->id == \Auth::user()->id) You @else {{ $subscription->adder->name }} @endif @endif</h5></td>
                </tr>
                @if($subscription->referral)
                <tr>
                    <td><h5>Referred By:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->referral->name }}</h5></td>
                </tr>
                @endif
            </table>
            @if(!$subscription->job_order && $subscription->status !== 'cancelled')
                <a href="{{ url('job-orders/create', $subscription->id) }}" class="btn btn-primary">Create Job Order</a>
            @endif
            @if($subscription->job_order)
                <a href="{{ url('job-orders/view', $subscription->job_order->id) }}" class="btn btn-primary">View Job Order</a>
            @endif

            @if($subscription->status == 'active' && $subscription->status !== 'cancelled')
            <hr>
            <h4>Update Fees Details</h4>
            <form class="mt-4" action="{{ url('subscriptions/update-installation-details', $subscription->id) }}" method="post">
                @csrf
                <div class="form-row">
                    <div class="form-group col-12">
                        <label for="id">Installation Fee</label>
                        <input type="number" min="0" name="installation_fee" placeholder="Enter installation fee" value="{{ $subscription->installation_fee }}" class="form-control" required>
                    </div>
                    <div class="form-group col-12">
                        <label for="installation_fee_payment_mode">Payment Mode for Installation Fee</label>
                        <select class="form-control @error('installation_fee_payment_mode') is-invalid @enderror" name="installation_fee_payment_mode" id="installation_fee_payment_mode">
                            <option value="" selected disabled>Select payment mode</option>
                            <option value="cash" {{ old('installation_fee_payment_mode', $subscription->installation_fee_payment_mode) == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="gcash" {{ old('installation_fee_payment_mode', $subscription->installation_fee_payment_mode) == 'gcash' ? 'selected' : '' }}>GCash</option>
                            <option value="paymaya" {{ old('installation_fee_payment_mode', $subscription->installation_fee_payment_mode) == 'paymaya' ? 'selected' : '' }}>Paymaya</option>
                            <option value="bank_transfer" {{ old('installation_fee_payment_mode', $subscription->installation_fee_payment_mode) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>
                    </div>
                    <div class="form-group col-12">
                        <label for="id">Other Fees</label>
                        <input type="number" min="0" name="other_fee" placeholder="Enter other fees" value="{{ $subscription->other_fee }}" class="form-control" required>
                    </div>
                    <div class="form-group col-12">
                        <label for="other_fee_payment_mode">Payment Mode for Other Fees</label>
                        <select class="form-control @error('other_fee_payment_mode') is-invalid @enderror" name="other_fee_payment_mode" id="other_fee_payment_mode">
                            <option value="" selected disabled>Select payment mode</option>
                            <option value="cash" {{ old('other_fee_payment_mode', $subscription->other_fee_payment_mode) == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="gcash" {{ old('other_fee_payment_mode', $subscription->other_fee_payment_mode) == 'gcash' ? 'selected' : '' }}>GCash</option>
                            <option value="paymaya" {{ old('other_fee_payment_mode', $subscription->other_fee_payment_mode) == 'paymaya' ? 'selected' : '' }}>Paymaya</option>
                            <option value="bank_transfer" {{ old('other_fee_payment_mode', $subscription->other_fee_payment_mode) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Update</button>
            </form>
            @endif
            @if ($subscription->status !== 'active' && $subscription->status !== 'cancelled')
                <hr>
                <h4>Update Subscription Status</h4>
                <form class="mt-4" action="{{ url('subscriptions/update-status', $subscription->id) }}" method="post">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-12">
                            <label for="remarks">Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="" selected disabled>Select Status</option>
                                @if($subscription->status == 'pending')
                                    <option value="cancelled">Cancel</option>
                                @endif
                                @if($subscription->status == 'for-activation')
                                    <option value="active">Activate</option>
                                    <option value="cancelled">Cancel</option>
                                @endif
                                @if($subscription->status == "ended")
                                    <option value="re-subscribe">Re-subscribe</option>
                                @endif
                                @if($subscription->status == "active")
                                    <option value="ended">End Subscription</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    @if($subscription->status == "ended")
                    <div class="form-row" id="resubscribeForm" hidden>
                        <div class="form-group col-12">
                            <label for="transaction_date">Reconnection Date</label>
                            <input type="date" id="transaction_date" name="transaction_date" class="form-control">
                        </div>
                        <div class="form-group col-12">
                            <label for="previous_balance">Previous Balance</label>
                            <input type="text" name="prev_balance" id="previous_balance" value="{{ number_format($balance, 2) }}" class="form-control" required readonly>
                        </div>
                        <div class="form-group col-12">
                            <label for="fee">Reconnection Fee</label>
                            <input type="number" min="0" name="fee" id="reconnection_fee" placeholder="Enter reconnection fees" value="0" class="form-control" required>
                        </div>
                        <div class="form-group col-12">
                            <label for="penalty">Penalty</label>
                            <input type="number" min="0" name="penalty" id="reconnection_penalty" placeholder="Enter reconnection penalty" value="{{ floatval($balance) > 0 ? 100 : 0 }}" class="form-control" required readonly>
                        </div>
                        <div class="form-group col-12">
                            <label for="penalty">Amount to be Paid</label>
                            <input type="text" id="amount_to_pay" value="0" class="form-control" readonly>
                        </div>
                        <div class="form-group col-12">
                            <label for="payment_mode">Payment Mode</label>
                            <select class="form-control @error('payment_mode') is-invalid @enderror" name="payment_mode" id="payment_mode">
                                <option value="" selected disabled>Select payment mode</option>
                                <option value="cash" {{ old('payment_mode') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="gcash" {{ old('payment_mode') == 'gcash' ? 'selected' : '' }}>GCash</option>
                                <option value="paymaya" {{ old('payment_mode') == 'paymaya' ? 'selected' : '' }}>Paymaya</option>
                                <option value="bank_transfer" {{ old('payment_mode') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            </select>
                        </div>
                        <div class="form-group col-12">
                            <label for="amount_paid">Amount Paid</label>
                            <input type="number" min="0" name="amount_paid" id="amount_paid" placeholder="Enter amount paid" value="0" class="form-control" required>
                        </div>
                        <div class="form-group col-12">
                            <label for="remarks">Remarks</label>
                            <textarea class="form-control" name="remarks" id="remarks" cols="5" rows="3"></textarea>
                        </div>
                        <h4>Balance: <span id="total_balance">{{ number_format($balance, 2) }}</span></h4>
                    </div>
                    @endif
                    @if($subscription->status == 'for-activation')
                    <div class="form-row" id="activeForm" hidden>
                        <div class="form-group col-12">
                            <label for="id">Activation Date</label>
                            <input type="date" name="activation_date" class="form-control">
                        </div>
                        <div class="form-group col-12">
                            <label for="id">Installation Fee</label>
                            <input type="number" min="0" name="installation_fee" placeholder="Enter installation fee" class="form-control">
                        </div>
                        <div class="form-group col-12">
                            <label for="installation_fee_payment_mode">Payment Mode for Installation Fee</label>
                            <select class="form-control @error('installation_fee_payment_mode') is-invalid @enderror" name="installation_fee_payment_mode" id="installation_fee_payment_mode">
                                <option value="" selected disabled>Select payment mode</option>
                                <option value="cash" {{ old('installation_fee_payment_mode') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="gcash" {{ old('installation_fee_payment_mode') == 'gcash' ? 'selected' : '' }}>GCash</option>
                                <option value="paymaya" {{ old('installation_fee_payment_mode') == 'paymaya' ? 'selected' : '' }}>Paymaya</option>
                                <option value="bank_transfer" {{ old('installation_fee_payment_mode') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            </select>
                        </div>
                        <div class="form-group col-12">
                            <label for="id">Other Fees</label>
                            <input type="number" min="0" name="other_fee" placeholder="Enter other fees" class="form-control">
                        </div>
                        <div class="form-group col-12">
                            <label for="other_fee_payment_mode">Payment Mode for Other Fees</label>
                            <select class="form-control @error('other_fee_payment_mode') is-invalid @enderror" name="other_fee_payment_mode" id="other_fee_payment_mode">
                                <option value="" selected disabled>Select payment mode</option>
                                <option value="cash" {{ old('other_fee_payment_mode') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="gcash" {{ old('other_fee_payment_mode') == 'gcash' ? 'selected' : '' }}>GCash</option>
                                <option value="paymaya" {{ old('other_fee_payment_mode') == 'paymaya' ? 'selected' : '' }}>Paymaya</option>
                                <option value="bank_transfer" {{ old('other_fee_payment_mode') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            </select>
                        </div>
                    </div>
                    @endif
                    @if($subscription->status == 'active')
                    <div class="form-row" id="endForm" hidden>
                        <div class="form-group col-12">
                            <label for="ed">End Date</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                    @endif
                    <button type="submit" id="activateSub" class="btn btn-primary mt-3" disabled>Update</button>
                </form>
            @endif
        </div>
    </div>
</div>
<div class="col-8">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>  
    @endif
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Billing </h4>
        </div>
        <div>
            <h6>Next Due Date: <span class="font-weight-bold">{{ $next_due_date ? \Carbon\Carbon::parse($next_due_date)->format('F d, Y') : '-' }} </span></h6>
            <h6>Previous Balance: <span class="font-weight-bold">{{ number_format($prev_bal, 2) }}</span></h6>
            <h6>Next Amount Due: <span class="font-weight-bold">{{ number_format($next_amount_due, 2) }}</span></h6>
            <h6>Total Next Due: <span class="font-weight-bold">{{ number_format($total_due, 2) }}</span></h6>
        </div>
        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Due Date</th>
                    <th>Payment Date</th>
                    <th>Amount Due</th>
                    <th>Discount</th>
                    <th>Penalty</th>
                    <th>Amount Paid</th>
                    <th>Balance</th>
                    @if($subscription->status == 'active')
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($subscription->billing as $k => $bill)
                    <tr>
                        <td>{{ ++$k }}</td>
                        <td>{{ \Carbon\Carbon::parse($bill->due_date)->format('F d, Y') }}</td>
                        <td>{{ $bill->payment_date ? \Carbon\Carbon::parse($bill->payment_date)->format('F d, Y') : '' }}</td>
                        <td>{{ number_format($bill->amount_due, 2) }}</td>
                        <td>{{ $bill->status == 'paid' ? number_format($bill->discount, 2) : '' }}</td>
                        <td>{{ $bill->penalty ? number_format($bill->penalty, 2) : '' }}</td>
                        <td>{{ $bill->amount_paid ? number_format($bill->amount_paid, 2) : '' }}</td>
                        <td>{{ number_format($bill->balance, 2) }}</td>

                        @if($subscription->status == 'active')
                            <td>
                                @if($bill->status == 'unpaid')
                                    <a href="{{ url('billing/pay', $bill->id) }}" class="btn btn-warning btn-sm round">Pay </a>
                                    <a href="{{ url('billing/pay-disconnect', $bill->id) }}" class="btn btn-danger btn-sm round">Disconnect </a>
                                @elseif($bill->status == 'paid')
                                    <a href="{{ url('billing/view', $bill->id) }}" class="btn btn-success btn-sm round">View </a>
                                    @if($subscription->billing()->where('status', '!=', 'unpaid')->orderBy('due_date', 'desc')->first()->id == $bill->id)
                                    <a href="{{ url('billing/edit', $bill->id) }}" class="btn btn-primary btn-sm round">Edit </a>
                                    @endif
                                @else
                                    No payment.
                                    @if($subscription->billing()->where('status', '!=', 'unpaid')->orderBy('due_date', 'desc')->first()->id == $bill->id)
                                    <a href="{{ url('billing/edit', $bill->id) }}" class="btn btn-primary btn-sm round">Edit </a>
                                    @endif
                                @endif
                                <button class="btn btn-secondary btn-sm round" id="demo{{ $bill->id }}" onclick="copyToClipboard(document.getElementById('demo{{ $bill->id }}').getAttribute('data-url'))" data-url="{{ url('billing-statement', encrypt($bill->id)) }}">Get Link</button>
                            </td>
                        @endif
                    </tr>
                @endforeach 
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
<script>

$('#status').change(function(){
            var val = $('#status option:selected').val();

            if(val == 'cancelled'){
                $('#activateSub').attr('disabled', false);
            }

            if(val == 'active'){
                $('#activeForm').removeAttr('hidden');
                $('#activeForm input').attr('required', true);
                $('#activateSub').attr('disabled', false);

                
                // $('#endForm').attr('hidden', true);
                // $('#endForm input').removeAttr('required');
            }

            if(val == 're-subscribe'){
                $('#resubscribeForm').removeAttr('hidden');
                $('#resubscribeForm input').attr('required', true);
                $('#activateSub').attr('disabled', true);
            }

            if(val == 'ended'){
                $('#endForm').removeAttr('hidden');
                $('#endForm input').attr('required', true);
                $('#activateSub').attr('disabled', false);

                // $('#activeForm').attr('hidden', true);
                // $('#activeForm input').removeAttr('required');
            }
        });
    $(document).ready(function(){ 

        // getTotalReconnectionBalance();
        // getTotalToBePaid();

        $('#status').change(function(){
            var val = $('#status option:selected').val();

            if(val == 'active'){
                $('#activeForm').removeAttr('hidden');
                $('#activeForm input').attr('required', true);
                $('#activateSub').attr('disabled', false);

                
                // $('#endForm').attr('hidden', true);
                // $('#endForm input').removeAttr('required');
            }

            if(val == 're-subscribe'){
                $('#resubscribeForm').removeAttr('hidden');
                $('#resubscribeForm input').attr('required', true);
                $('#activateSub').attr('disabled', true);
            }

            if(val == 'ended'){
                $('#endForm').removeAttr('hidden');
                $('#endForm input').attr('required', true);
                $('#activateSub').attr('disabled', false);

                // $('#activeForm').attr('hidden', true);
                // $('#activeForm input').removeAttr('required');
            }
        });

        $('#activateSub').click(function(){
            var form = $(this).parents("form:first");
            form.submit(function () {
                $('#activateSub').attr('hidden', true);
            });
        });

        $("#reconnection_fee, #reconnection_penalty, #amount_paid").on('keyup', function() {
            getTotalReconnectionBalance();
            getTotalToBePaid();
        });

        $("#transaction_date").on('change, input', function() {
            getTotalReconnectionBalance();
            getTotalToBePaid();
        });

    });

    function getTotalReconnectionBalance() {
        var transactionDate = document.getElementById("transaction_date").value;
        var prevBalanceInput = document.getElementById("previous_balance").value;
        var connectionFeeInput = document.getElementById("reconnection_fee").value;
        var penaltyFeeInput = document.getElementById("reconnection_penalty").value;
        var amountPaidInput = document.getElementById("amount_paid").value;

        // Clean and validate input
        var prevBalance = parseFloat(prevBalanceInput.replace(/,/g, ''));
        var connectionFee = parseFloat(connectionFeeInput);
        var penaltyFee = parseFloat(penaltyFeeInput);
        var amountPaid = parseFloat(amountPaidInput);

        // Set default values for fields that are empty or invalid
        if (isNaN(connectionFee)) {
            connectionFee = 0;
        }
        if (isNaN(penaltyFee)) {
            penaltyFee = 0;
        }
        if (isNaN(amountPaid)) {
            amountPaid = 0;
        }

        var total_balance = (prevBalance + connectionFee + penaltyFee) - amountPaid;

        if (transactionDate !== "") {
            $("#activateSub").attr('disabled', false);
        } else {
            $("#activateSub").attr('disabled', true);
        }

        $("#total_balance").text(total_balance.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,'));
    }

    function getTotalToBePaid() {
        var transactionDate = document.getElementById("transaction_date").value;
        var prevBalanceInput = document.getElementById("previous_balance").value;
        var connectionFeeInput = document.getElementById("reconnection_fee").value;
        var penaltyFeeInput = document.getElementById("reconnection_penalty").value;
        var amountPaidInput = document.getElementById("amount_paid").value;

        // Clean and validate input
        var prevBalance = parseFloat(prevBalanceInput.replace(/,/g, ''));
        var connectionFee = parseFloat(connectionFeeInput);
        var penaltyFee = parseFloat(penaltyFeeInput);
        var amountPaid = parseFloat(amountPaidInput);

        // Set default values for fields that are empty or invalid
        if (isNaN(connectionFee)) {
            connectionFee = 0;
        }
        if (isNaN(penaltyFee)) {
            penaltyFee = 0;
        }
        if (isNaN(amountPaid)) {
            amountPaid = 0;
        }

        var total_balance = prevBalance + connectionFee + penaltyFee;

        // if (prevBalance == 0) {
        //     $("#activateSub").attr('disabled', false);
        // } else if (amountPaid > 0 && transactionDate !== "") {
        //     $("#activateSub").attr('disabled', false);
        // } else if (amountPaid == total_balance) {
        //     $("#activateSub").attr('disabled', false);
        // } else {
        //     $("#activateSub").attr('disabled', true);
        // }

        $("#amount_to_pay").val(total_balance.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,'));
    }

    function copyToClipboard(text) {
        window.prompt("Copy to clipboard: Ctrl+C, Enter", text);
    }
</script>
@endsection