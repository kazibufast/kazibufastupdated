@extends('layouts.master')
@section('title', 'Billing Multiple Print')

@section('content')
<div class="col-4">
    <div class="QA_section card mb-4">
        <div class="card-body">
            <div class="white_box_tittle list_header">
                <h4>Billing Multiple Print </h4>
                <button class="btn btn-info float-right" id="print"><i class="fa fa-print"></i>Print</button>
            </div>
        </div>
    </div>
</div>
<div class="col-8">
    <div class="QA_section card">
        <div class="card-body">
            <div class="printableArea" style="background: #fff;">
                @foreach($billings as $billing)
                    <div style="width: 100%;">
                        <table style="width: 100%; margin-top: 50px;">
                            <tr>
                                <td style="text-align: right; padding-bottom: 50px; width: 40%; padding-right: 10px;">
                                    <img src="{{ asset('img/kazibu.png') }}" style="height: 100px; width: 100px; text-align: center;" alt="">
                                </td>
                                <td style="padding-left: 10px;">
                                    {{-- @if(env('DEFAULT_BRANCH') == 1)
                                    <h3 style="margin-top: -40px; font-weight: bold;">KAZIBUFAST NETWORKS</h3>
                                    <h5 style="margin-top: -10px;">Address: Max Building, Pooc Oriental, Tubigon, Bohol</h5>
                                    <h5 style="margin-top: -10px;">Contact No: 09505358971</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 2)
                                    <h3 style="margin-top: -40px; font-weight: bold;">KAZIBUFAST NETWORKS SAN MIGUEL</h3>
                                    <h5 style="margin-top: -10px;">Address: Purok 6 Mahayag, San Miguel, Bohol</h5>
                                    <h5 style="margin-top: -10px;">Contact No: 09505358971</h5>
                                    @endif --}}
                                    @if(env('DEFAULT_BRANCH') == 1)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    {{-- <h5 style="margin-top: -10px; font-size: 14px;">Address: Max Building, Pooc Oriental, Tubigon, Bohol</h5> --}}
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Brgy. Potohan(corner Cecile Enterprises), Tubigon</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09505358971</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 2)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    {{-- <h5 style="margin-top: -10px; font-size: 14px;">Address: Purok 6 Mahayag, San Miguel, Bohol</h5> --}}
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Poblacion, San Miguel, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09505358971</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 3)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Brgy. San Jose, Talibon, Bohol across Caltex Gas Station</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09670140740</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 4)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Poblacion(beside FCB), Getafe, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09204839944</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 5)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Brgy. Potohan(corner Cecile Enterprises), Tubigon</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09505358971</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 6)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Brgy. San Jose Pres. CPG. Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09691112050</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 7)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Poblacion 2, Mabini, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09750380315</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 8)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Poblacion Sur, Carmen, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09104626865</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 9)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Sitio Tawid, Poblacion, Trinidad, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09194384068</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 10)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Songculan, Dauis, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09097492028</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 11)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Songculan, Dauis, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09097492028</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 13)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Tagbilaran City, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09178918925</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 17)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST HOTSPOT NET & PISONET</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Sitio Cubacob Purok 2, Bentig, Calape</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09504743936</h5>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align: center;">
                                    <h4 class="font-weight-bold">Payment Details</h4>
                                </td>
                            </tr>
                        </table>
                        <div class="p-5">
                        <table class="table table-bordered" style="margin-bottom: 20px;">
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Account Number: </td>
                                    <td class="font-weight-bold">{{ $billing->subscription->subscription_id }}</td>
                                    <td style="width: 20%;" class="text-dark">Account Name: </td>
                                    <td class="font-weight-bold">{{ $billing->subscription->user->name }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Plan: </td>
                                    <td class="font-weight-bold">{{ $billing->subscription->plan->name . ' ' . $billing->subscription->plan->description }}</td>
                                    <td style="width: 20%;" class="text-dark">Transacted By: </td>
                                    <td class="font-weight-bold">{{ $billing->transactor->name }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Due Date: </td>
                                    <td class="font-weight-bold" colspan="3">{{ \Carbon\Carbon::parse($billing->due_date)->format('F d, Y') }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Payment Mode: </td>
                                    <td class="font-weight-bold" colspan="3">{{ ucfirst($billing->payment_mode) }}</td>
                                </tr>
                                @if($billing->notes)
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Notes: </td>
                                    <td class="font-weight-bold" colspan="3">{{ $billing->notes }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Payment Date: </td>
                                    <td class="font-weight-bold" colspan="3">{{ \Carbon\Carbon::parse($billing->payment_date)->format('F d, Y') }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Previous Balance: </td>
                                    <td class="font-weight-bold">{{ number_format($billing->prev_balance, 2) }}</td>
                                    <td style="width: 20%;" class="text-dark">Current Charges: </td>
                                    <td class="font-weight-bold">{{ number_format($billing->original_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Total Amount Due: </td>
                                    <td class="font-weight-bold" colspan="3">{{ number_format($billing->amount_due, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Discount: </td>
                                    <td class="font-weight-bold" colspan="3">{{ number_format($billing->discount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Paid Amount: </td>
                                    <td class="font-weight-bold" colspan="3">{{ number_format($billing->amount_paid, 2) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <hr style="border-top: 1px dashed #000;">
                    @endforeach
                </div>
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