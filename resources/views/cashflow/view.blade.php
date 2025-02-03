@extends('layouts.master')
@section('title', 'Transaction Details')

@section('content')
<div class="col-4">
    <div class="QA_section card mb-4">
        <div class="card-body">
            <div class="white_box_tittle list_header">
                <h4>Transaction Details </h4>
                @if(!$cashflow->subscription)
                <a href="{{ url('cashflow/edit', $cashflow->id) }}">Edit Transaction</a>
                @endif
            </div>
           
            <table style="width: 100%;" class="mb-4">
                <tr>
                    <td style="width: 40%;"><h5>Reference No:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $cashflow->reference_number }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Transaction Details</h5></td>
                    <td><h5 class="font-weight-bold">{{ $cashflow->details }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Transacted By</h5></td>
                    <td><h5 class="font-weight-bold">{{ $cashflow->transactor->name }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Transaction Date:</h5></td>
                    <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($cashflow->date)->format('F d, Y') }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Transaction Type</h5></td>
                    <td><h5 class="font-weight-bold">@if($cashflow->type == 'in') Cash In @else  Cash Out @endif</h5></td>
                </tr>
                <tr>
                    <td><h5>Amount</h5></td>
                    <td><h5 class="font-weight-bold">@if($cashflow->type == 'in') {{ number_format($cashflow->debit_amount, 2) }} @else ({{ number_format($cashflow->credit_amount, 2) }}) @endif</h5></td>
                </tr>
            </table>
            <hr>
            <hr>
            @if($cashflow->subscription && auth()->user()->user_type == 'admin')
                <a href="{{ url('subscriptions/view', $cashflow->subscription_id) }}" class="btn btn-primary">View Subscription Details</a>
            @endif

            @if($cashflow->billing)
                <a href="{{ url('billing/view', $cashflow->billing_id) }}" class="btn btn-primary">View Billing Details</a>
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
    <div class="QA_section card">
        <div class="card-body">
            <div class="printableArea" style="background: #fff;">
                <table style="width: 100%; margin-top: 70px;">
                    <tr>
                        <td style="text-align: right; padding-bottom: 50px; width: 40%; padding-right: 10px;">
                            <img src="{{ asset('img/kazibu.png') }}" style="height: 100px; width: 100px; text-align: center;" alt="">
                        </td>
                        <td style="padding-left: 10px;">
                            @if(env('DEFAULT_BRANCH') == 1)
                            <h3 style="margin-top: -40px; font-weight: bold;">KAZIBUFAST NETWORKS</h3>
                            <h5 style="margin-top: -10px;">Address: Max Building, Pooc Oriental, Tubigon, Bohol</h5>
                            <h5 style="margin-top: -10px;">Contact No: 09505358971</h5>
                            @endif
                            @if(env('DEFAULT_BRANCH') == 2)
                            <h3 style="margin-top: -40px; font-weight: bold;">KAZIBUFAST NETWORKS SAN MIGUEL</h3>
                            <h5 style="margin-top: -10px;">Address: Purok 6 Mahayag, San Miguel, Bohol</h5>
                            <h5 style="margin-top: -10px;">Contact No: 09505358971</h5>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center;">
                            <h4 class="font-weight-bold">Transaction Details</h4>
                        </td>
                    </tr>
                </table>
                <div class="p-5">
                    <table class="table table-bordered">
                        <tr>
                            <td style="width: 30%;" class="text-dark">Reference No: </td>
                            <td class="font-weight-bold">{{ $cashflow->reference_number }}</td>
                        </tr>

                        <tr>
                            <td style="width: 30%;" class="text-dark">Transaction Details: </td>
                            <td class="font-weight-bold">{{ $cashflow->details }}</td>
                        </tr>
                        
                        <tr>
                            <td style="width: 30%;" class="text-dark">Transacted By: </td>
                            <td class="font-weight-bold">{{ $cashflow->transactor->name }}</td>
                        </tr>
                        
                        <tr>
                            <td style="width: 30%;" class="text-dark">Payment Mode: </td>
                            <td class="font-weight-bold">{{ ucfirst($cashflow->payment_mode) }}</td>
                        </tr>

                        <tr>
                            <td style="width: 30%;" class="text-dark">Notes: </td>
                            <td class="font-weight-bold">{{ ucfirst($cashflow->notes) }}</td>
                        </tr>
                        
                        <tr>
                            <td style="width: 30%;" class="text-dark">Transaction Date: </td>
                            <td class="font-weight-bold">{{ \Carbon\Carbon::parse($cashflow->date)->format('F d, Y') }}</td>
                        </tr>
                        
                        <tr>
                            <td style="width: 30%;" class="text-dark">Transaction Type: </td>
                            <td class="font-weight-bold">@if($cashflow->type == 'in') Cash In @else  Cash Out @endif</td>
                        </tr>
                        
                        <tr>
                            <td style="width: 30%;" class="text-dark">Transaction Amount: </td>
                            <td class="font-weight-bold">@if($cashflow->type == 'in') {{ number_format($cashflow->debit_amount, 2) }} @else ({{ number_format($cashflow->credit_amount, 2) }}) @endif</td>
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