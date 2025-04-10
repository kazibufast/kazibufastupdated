@extends('layouts.master')
@section('title', 'Billing')

@section('content')
<div class="col-4">
    <div class="QA_section card mb-2">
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
            <table style="width: 100%;" class="mb-2">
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
    <div class="QA_section card">
        <div class="card-body">
            <div class="printableArea" style="background: #fff;">
                <table style="width: 100%; margin-top: 20px;">
                    <tr>
                        <td style="text-align: right; padding-bottom: 50px; width: 40%; padding-right: 10px;">
                            <img src="{{ asset('img/kazibu.png') }}" style="height: 100px; width: 100px; text-align: center;" alt="">
                        </td>
                        <td style="padding-left: 10px;">
                            @if(env('DEFAULT_BRANCH') == 1)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            {{-- <h5 style="margin-top: -20px;">Address: Max Building, Pooc Oriental, Tubigon, Bohol</h5> --}}
                            <h5 style="margin-top: -20px;">Address: Brgy. Potohan(corner Cecile Enterprises), Tubigon</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09505358971</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 2)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            {{-- <h5 style="margin-top: -20;">Address: Purok 6 Mahayag, San Miguel, Bohol</h5> --}}
                            <h5 style="margin-top: -20;">Address: Poblacion, San Miguel, Bohol</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09505358971</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 3)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Brgy. San Jose, Talibon, Bohol across Caltex Gas Station</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09670140740</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 4)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Poblacion(beside FCB), Getafe, Bohol</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09204839944</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 5)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Brgy. Potohan(corner Cecile Enterprises), Tubigon</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09505358971</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 6)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Brgy. San Jose Pres. CPG. Bohol</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09691112050</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 7)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Poblacion 2, Mabini, Bohol</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09750380315</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 8)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Poblacion Sur, Carmen, Bohol</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09104626865</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 9)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Sitio Tawid, Poblacion, Trinidad, Bohol</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09194384068</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 10)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Songculan, Dauis, Bohol</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09097492028</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 11)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Songculan, Dauis, Bohol</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09097492028</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 13)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Tagbilaran City, Bohol</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09178918925</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 17)
                            <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                            <h5 style="margin-top: -20;">Address: Sitio Cubacob Purok 2, Bentig, Calape</h5>
                            <h5 style="margin-top: -20px;">Contact No: 09504743936</h5>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center;">
                            <h4 class="font-weight-bold">Payment Details</h4>
                        </td>
                    </tr>
                </table>
                <div class="p-0">
                <table class="table table-bordered">
                        <tr>
                            <td style="width: 30%;" class="text-dark">Account Number: </td>
                            <td class="font-weight-bold">{{ $subscription->subscription_id }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Account Name: </td>
                            <td class="font-weight-bold">{{ $subscription->user->name }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Plan: </td>
                            <td class="font-weight-bold">{{ $subscription->plan->name . ' ' . $subscription->plan->description }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Transacted By: </td>
                            <td class="font-weight-bold">{{ $billing->transactor->name }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Due Date: </td>
                            <td class="font-weight-bold">{{ \Carbon\Carbon::parse($billing->due_date)->format('F d, Y') }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Payment Mode: </td>
                            <td class="font-weight-bold">{{ ucfirst($billing->payment_mode) }}</td>
                        </tr>
                        @if($billing->notes)
                        <tr>
                            <td style="width: 30%;" class="text-dark">Notes: </td>
                            <td class="font-weight-bold">{{ $billing->notes }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td style="width: 30%;" class="text-dark">Payment Date: </td>
                            <td class="font-weight-bold">{{ \Carbon\Carbon::parse($billing->payment_date)->format('F d, Y') }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Previous Balance: </td>
                            <td class="font-weight-bold">{{ number_format($billing->prev_balance, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Current Charges: </td>
                            <td class="font-weight-bold">{{ number_format($billing->original_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Total Amount Due: </td>
                            <td class="font-weight-bold">{{ number_format($billing->amount_due, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Discount: </td>
                            <td class="font-weight-bold">{{ number_format($billing->discount, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Penalty: </td>
                            <td class="font-weight-bold">{{ number_format($billing->penalty, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="width: 30%;" class="text-dark">Paid Amount: </td>
                            <td class="font-weight-bold">{{ number_format($billing->amount_paid, 2) }}</td>
                        </tr>
                    </table>
                </div>
                <button class="btn btn-info float-right" id="print"><i class="fa fa-print"></i>Print</button>
            </div>
        </div>
        
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        $("#print").click(function() {
            $('button').hide();

            var mode = 'iframe'; //popup
            var close = mode == "popup";
            var options = {
                mode: mode,
                popClose: close
            };
            $("div.printableArea").printArea(options);

            $('button').show();
        });
        
    });
</script>
@endsection