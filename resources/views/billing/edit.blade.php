@extends('layouts.master')
@section('title', 'Update Billing')

@section('content')
<div class="col-4">
    <div class="QA_section card mb-4">
        <div class="card-body">
            <div class="white_box_tittle list_header">
                <h4>Subscription </h4>
            </div>
            @if (auth()->user()->user_type === 'admin')
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>Info!</strong> Click blue texts to view details.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div> 
            @endif
            <table style="width: 100%;" class="mb-4">
                <tr>
                    <td><h5>Account No.:</h5></td>
                    <td>
                        <h5 class="font-weight-bold">
                            @if(auth()->user()->user_type === 'cashier')
                                {{ $subscription->subscription_id }}
                            @else
                                <a href="{{ url('subscriptions/view', $subscription->id) }}">{{ $subscription->subscription_id }}</a>
                            @endif
                        </h5>
                    </td>
                </tr>
                <tr>
                    <td><h5>Account Name:</h5></td>
                    <td>
                        <h5 class="font-weight-bold">
                            @if(auth()->user()->user_type === 'cashier')
                                {{ $subscription->user->name }}
                            @else
                                <a href="{{ url('clients/view', $subscription->user->id) }}">{{ $subscription->user->name }}</a>
                            @endif
                        </h5>
                    </td>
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
                        ">
                            {{ ucfirst($subscription->status) }}
                        </h5>
                    </td>
                </tr>
                <tr>
                    <td><h5>Transaction Date:</h5></td>
                    <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($subscription->transaction_date)->format('F d, Y') }}</h5></td>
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
                    <td><h5>Added By:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->adder->name }}</h5></td>
                </tr>
                @if($subscription->referral)
                <tr>
                    <td><h5>Referred By:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $subscription->referral->name }}</h5></td>
                </tr>
                @endif
            </table>
           

        </div>
    </div>
</div>
<div class="col-8">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show col-md-6" role="alert">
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
        <form action="{{ url('billing/submit-update-payment', $billing->id) }}" method="POST" id="paymentForm" class="mt-3 mb-5">
            @csrf

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="dueDates">Due Date</label>
                    <input type="date" class="form-control @error('due_date') is-invalid @enderror" name="due_date" id="dueDates" readonly value="{{ old('due_date', $billing->due_date) }}">
                    @error('due_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="prevBal">Previous Balance</label>
                    <input type="text" class="form-control @error('prev_balance') is-invalid @enderror" name="prev_balance" id="prevBal" readonly value="{{ old('prev_balance', number_format($billing->prev_balance, 2)) }}">
                    @error('prev_balance')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="currentCharges">Current Charges</label>
                    <input type="text" class="form-control @error('original_amount') is-invalid @enderror" name="original_amount" id="currentCharges" readonly value="{{ old('original_amount', number_format($billing->original_amount, 2)) }}">
                    @error('original_amount')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="amountDue">Total Amount Due</label>
                    <input type="text" class="form-control @error('amount_due') is-invalid @enderror" name="amount_due" id="amountDue" readonly value="{{ old('amount_due', number_format($billing->amount_due, 2)) }}">
                    @error('amount_due')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="paymentDate">Payment Date</label>
                    <input type="date" class="form-control @error('payment_date') is-invalid @enderror" name="payment_date" id="paymentDate" value="{{ old('payment_date', \Carbon\Carbon::parse($billing->payment_date)->toDateString()) }}">
                    @error('payment_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="payment_mode">Payment Mode</label>
                    <select class="form-control @error('payment_mode') is-invalid @enderror" name="payment_mode" id="payment_mode" required>
                        <option value="" selected disabled>Select payment mode</option>
                        <option value="cash" {{ old('payment_mode', $billing->payment_mode) == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="gcash" {{ old('payment_mode', $billing->payment_mode) == 'gcash' ? 'selected' : '' }}>GCash</option>
                        <option value="paymaya" {{ old('payment_mode', $billing->payment_mode) == 'paymaya' ? 'selected' : '' }}>Paymaya</option>
                        <option value="bank_transfer" {{ old('payment_mode', $billing->payment_mode) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                    @error('payment_mode')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            
            <div class="form-row" id="notesContainer" {{ ($billing->payment_mode !== 'cash' ? '' : 'hidden') }}>
                <div class="form-group col-md-6">
                    <label for="paymentNotes">Notes</label>
                    <input type="text" class="form-control @error('notes') is-invalid @enderror" placeholder="Enter notes" name="notes" id="paymentNotes" value="{{ old('notes', $billing->notes) }}">
                    @error('notes')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="discount">Discount</label>
                    <input type="number" min="0" class="form-control @error('discount') is-invalid @enderror" name="discount" id="discount" placeholder="Enter discount amount" value="{{ old('discount', $billing->discount) }}">
                    @error('discount')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="penalty">Penalty</label>
                    <input type="number" min="0" class="form-control @error('penalty') is-invalid @enderror" name="penalty" id="penalty" placeholder="Enter penalty amount" value="{{ old('penalty', $billing->penalty) }}" readonly>
                    @error('penalty')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="original_payment">Original Payment</label>
                    <input type="number" min="1" class="form-control @error('original_payment') is-invalid @enderror" name="original_payment" id="original_payment" placeholder="Enter payment amount" value="{{ old('original_payment', $billing->amount_paid) }}" disabled>
                    @error('original_payment')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="payment">Adjusted Payment</label>
                    <input type="number" min="1" class="form-control @error('payment') is-invalid @enderror" name="payment" id="payment" placeholder="Enter payment amount" value="{{ old('payment') }}">
                    @error('payment')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="balance">Balance</label>
                    <h4><span id="balance">{{ $billing->balance }}</span></h4>
                </div>
            </div>
            {{-- <h4>Balance: <span id="balance">{{ (today()->diffInDays($billing->due_date) >= 8  && strtotime($billing->due_date) <= strtotime('today') ? $billing->amount_due + 100 : $billing->amount_due) }}</span></h4> --}}

            {{-- <h4>Balance: <span id="balance">{{ $billing->amount_due - ($billing->discount + $billing->amount_paid) }}</span></h4> --}}

            <button type="submit" id="submitPayment" class="btn btn-primary mt-3">Update Payment</button>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        var amount_due  =   {!! $billing->amount_due !!};
        var payment     =   {!! $billing->amount_paid ? $billing->amount_paid : 0 !!};
        var discount    =   {!! $billing->discount ? $billing->discount : 0 !!};
        var penalty     =   $("#penalty").val();

        $('#payment, #discount, #penalty').on('keyup keydown', function(){
            payment     =   $("#payment").val();
            discount    =   $("#discount").val();

            if(discount.length < 1){
                discount = 0;
            }

            if(penalty.length < 1){
                penalty = 0;
            }

            if(payment.length < 1){
                payment = 0;
            }

            // var balance = parseFloat(amount_due) - (parseFloat(payment) + parseFloat(discount));
            var balance = (+parseFloat(amount_due) + parseFloat(penalty) - (parseFloat(payment) + parseFloat(discount)));
            console.log(balance);
            if(payment.length < 1 && discount.length < 1){
                balance = amount_due;
            }

            if(balance < 0){
                $('#submitPayment').attr('disabled', true);
            }else{
                $('#submitPayment').removeAttr('disabled');
            }

            $('#balance').text(balance);
        });

        // $('#discount').on('keyup keydown', function(){
        //     discount = $(this).val();

        //     if(discount.length < 1){
        //         discount = 0;
        //     }

        //     var balance = parseFloat(amount_due) - (parseFloat(payment) + parseFloat(discount));

        //     if(payment.length < 1 && discount.length < 1){
        //         balance = amount_due;
        //     }

        //     if(balance < 0){
        //         $('#submitPayment').attr('disabled', true);
        //     }else{
        //         $('#submitPayment').removeAttr('disabled');
        //     }

        //     $('#balance').text(balance);
        // });

        $('#submitPayment').click(function(){
            var form = $(this).parents("form:first");
            form.submit(function () {
                $('#submitPayment').attr('hidden', true);
            });
        });

        $('#payment_mode').change(function(){
            var val = $('#payment_mode option:selected').val();

            if(val != 'cash'){
                $('#notesContainer').removeAttr('hidden');
            }else{
                $('#notesContainer').attr('hidden', true);
            }
        });
        
    });
</script>
@endsection