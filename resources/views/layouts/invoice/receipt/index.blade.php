@extends('layouts.invoice.master')
@section('title', 'KAZIBUFAST NETWORKS | Invoice')

@section('styles')
    <style>
        .text-white {
            color: white !important;
        }
    </style>
@endsection

@section('content')
    @include('layouts.invoice.header')

    <div class="w-100 p-2 pr-lg-3 pl-lg-5 py-lg-3 mx-auto">
            <div class="QA_section card">
                <div class="card-body mt-5 mt-lg-0">
                    <div class="printableArea" style="background: #fff;">
                        <table style="width: 100%; margin-top: 20px;">
                            <tr>
                                <td style="text-align: right; padding-bottom: 50px; width: 30%; padding-right: 20px;">
                                    <img src="{{ asset('img/kazibu.png') }}" style="height: 100px; width: 100px; text-align: center;" alt="">
                                </td>
                                <td style="padding-left: 10px;">
                                    <h3 style="margin-top: -50px; font-weight: bold;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px;">Address: Brgy. Potohan(corner Cecile Enterprises), Tubigon</h5>
                                    <h5 style="margin-top: -10px;">Contact No: 09505358971</h5>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align: center;">
                                    <h4 class="font-weight-bold">Billing Details</h4>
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
                                    <td style="width: 30%;" class="text-dark">Discount: </td>
                                    <td class="font-weight-bold">0</td>
                                </tr>
                                <tr>
                                    <td style="width: 30%;" class="text-dark">Penalty: </td>
                                    <td class="font-weight-bold">{{ number_format($billing->penalty, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 30%;" class="text-dark">Total Amount Due: </td>
                                    <td class="font-weight-bold">{{ number_format($billing->amount_due, 2) }}</td>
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
    @include('layouts.invoice.footer')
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