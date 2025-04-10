@extends('layouts.master')
@section('title', 'Billing Multiple Print')

@section('styles')
<style>
    @media print {
  .footer {page-break-after: always;}
}
</style>
@endsection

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
                    @php
                        $counter++;
                    @endphp

                    
                    <div style="width: 100%; height: 600px; @if($counter == 2) page-break-after: always; @endif">
                        <table style="width: 100%; margin-top: 80px;">
                            <tr>
                                <td style="text-align: right; padding-bottom: 50px; width: 40%; padding-right: 10px;">
                                    <img src="{{ asset('img/kazibu.png') }}" style="height: 60px; width: 60px; text-align: center;" alt="">
                                </td>
                                <td style="padding-left: 10px;">
                                    {{-- @if(env('DEFAULT_BRANCH') == 1)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST NETWORKS</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Max Building, Pooc Oriental, Tubigon, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09505358971</h5>
                                    @endif
                                    @if(env('DEFAULT_BRANCH') == 2)
                                    <h3 style="margin-top: -40px; font-weight: bold; font-size: 16px;">KAZIBUFAST NETWORKS SAN MIGUEL</h3>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Address: Purok 6 Mahayag, San Miguel, Bohol</h5>
                                    <h5 style="margin-top: -10px; font-size: 14px;">Contact No: 09505358971</h5>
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
                                <td colspan="2" style="text-align: center; ">
                                    <h4 class="font-weight-bold" style="margin-top: -30px;">STATEMENT OF ACCOUNT</h4>
                                </td>
                            </tr>
                        </table>
                        <div class="p-5">
                        <table style="width: 100%; margin-top: -50px;">
                            <tr>
                                <td style="width: 49%;">
                                    <table class="table" >
                                        <tr style="border-bottom: 1px solid black;">
                                            <td style="padding: 2px; width: 100%; font-weight: bold; font-size: 14px;" colspan="2">BILL TO</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; padding: 2px; font-size: 12px;">NAME</td>
                                            <td style="padding: 2px; font-size: 12px;">{{ strtoupper($billing->subscription->user->name) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; padding: 2px; font-size: 12px;">ADRESS</td>
                                            <td style="padding: 2px; font-size: 12px;">{{ strtoupper($billing->subscription->user->street . ', ' . $billing->subscription->user->barangay . ', ' . $billing->subscription->user->town . ', ' . $billing->subscription->user->province) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; padding: 2px; font-size: 12px;">CONTACT #</td>
                                            <td style="padding: 2px; font-size: 12px;">{{ strtoupper($billing->subscription->user->mobile_number) }}</td>
                                        </tr>
                                    </table>
                                </td>
                                <td style="width: 2%;"></td>
                                <td style="width: 49%;">
                                    <table class="table table-bordered" >
                                        <tr>
                                            <td style="width: 50%; padding: 2px; font-size: 12px;">BILL DATE</td>
                                            <td style="padding: 2px; font-size: 12px;" class="text-right">{{ Carbon\Carbon::now()->format('F d, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 50%; padding: 2px; font-size: 12px;">ACCOUNT NUMBER</td>
                                            <td style="padding: 2px; font-size: 12px;" class="text-right">{{ strtoupper($billing->subscription->subscription_id) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 50%; padding: 2px; font-size: 12px;">PAYMENT DUE DATE</td>
                                            <td style="padding: 2px; font-size: 12px;" class="text-right">{{ Carbon\Carbon::parse($billing->due_date)->format('F d, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 50%; padding: 2px;  font-size: 12px;">TOTAL AMOUNT DUE</td>
                                            <td style="padding: 2px;  font-size: 12px;" class="text-right">Php {{ number_format($billing->amount_due, 2) }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                        <table style="width: 100%; margin-top: -15px;">
                            <td style="width: 50%;">
                                <table class="table" >
                                    <tr style="border-bottom: 1px solid black;">
                                        <td style="padding: 8px; width: 100%; font-weight: bold; font-size: 14px;" colspan="2">BILLING SUMMARY</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 40%; padding: 8px; font-size: 12px;">PREVIOUS BALANCE</td>
                                        <td style="padding: 8px;font-size: 12px;" class="text-right">Php {{ number_format($billing->prev_balance, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 40%; padding: 8px;font-size: 12px;">CURRENT CHARGES</td>
                                        <td style="padding: 8px;font-size: 12px;" class="text-right">Php {{ number_format($billing->original_amount, 2) }}</td>
                                    </tr>
                                    <tr style="border-top: 2px solid black;">
                                        <td style="width: 40%; padding: 8px; font-size: 14px;" class="font-weight-bold">TOTAL AMOUNT DUE</td>
                                        <td style="padding: 8px; font-size: 14px;" class="text-right font-weight-bold">Php {{ number_format($billing->amount_due, 2) }}</td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width: 40%;">
                            </td>
                        </table>
                        <i><p style="text-align: center; color: black; font-size: 11px; margin-top: -10px;">Your account balance is Php {{ number_format($billing->amount_due, 2) }}. Please make your payment to cover the balance by the due date.</p></i>
                        <table style="width: 100%; margin-top: -10px;">
                            <td style="width: 60%;">
                                <table class="table" >
                                    <tr>
                                        <td style="padding: 2px; width: 100%; font-weight: bold; font-size: 14px;" colspan="2">Payment Options</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px; padding:2px;">GCash</td>
                                        <td style="font-size: 12px; padding:2px;">0950 535 8971</td>
                                    </tr>
                                   
                                    <tr>
                                        <td style="font-size: 12px; padding:2px;">Metrobank</td>
                                        <td style="font-size: 12px; padding:2px;">
                                            Acct # 717 3 717 601824
                                            <br> 
                                            Acct Name: Braiel Tapdasan
                                        </td>
                                    </tr>

                                    @if(env('DEFAULT BRANCH') == 1)
                                    <tr>
                                        <td style="font-size: 12px; padding:2px;">Office Address</td>
                                        <td style="font-size: 12px; padding:2px;">Max Building, Pooc Oriental, Tubigon, Bohol</td>
                                    </tr>
                                    @endif
                                    @if(env('DEFAULT BRANCH') == 2)
                                    <tr>
                                        <td style="font-size: 12px; padding:2px;">Office Address</td>
                                        <td style="font-size: 12px; padding:2px;">Purok 6 Mahayag, San Miguel, Bohol</td>
                                    </tr>
                                    @endif
                                   
                                </table>
                            </td>
                            <td style="width: 30%;">
                                <table class="table" >
                                    <tr>
                                        <td style="padding: 8px; width: 100%; font-weight: bold; font-size: 14px;"></td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold" style="font-size: 12px; padding:2px;">Billing Questions?</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 12px; padding:2px;">
                                            Email us at kazibufast@gmail.com
                                            <br>or message us on facebook.com/kazibufast
                                            <br>or contact us at +63 930 540 1449
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </table>
                        <!-- <table class="table table-bordered" style="margin-bottom: 50px;">
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Account Number: </td>
                                    <td class="font-weight-bold">{{ $billing->subscription->subscription_id }}</td>
                                    <td style="width: 20%;" class="text-dark">Account Name: </td>
                                    <td class="font-weight-bold">{{ $billing->subscription->user->name }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Contact No.: </td>
                                    <td class="font-weight-bold">{{ $billing->subscription->user->mobile_number }}</td>
                                    <td style="width: 20%;" class="text-dark">Address: </td>
                                    <td class="font-weight-bold">{{ $billing->subscription->user->street }}, {{ $billing->subscription->user->barangay }}, {{ $billing->subscription->user->town }}, {{ $billing->subscription->user->province }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Plan: </td>
                                    <td class="font-weight-bold" colspan="3">{{ $billing->subscription->plan->name . ' ' . $billing->subscription->plan->description }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Due Date: </td>
                                    <td class="font-weight-bold" colspan="3">{{ \Carbon\Carbon::parse($billing->due_date)->format('F d, Y') }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Previous Balance: </td>
                                    <td class="font-weight-bold" colspan="3">{{ number_format($billing->prev_balance, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Current Charges: </td>
                                    <td class="font-weight-bold" colspan="3">{{ number_format($billing->original_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;" class="text-dark">Total Amount Due: </td>
                                    <td class="font-weight-bold" colspan="3">{{ number_format($billing->amount_due, 2) }}</td>
                                </tr>
                            </table> -->
                        </div>
                    </div>

                    @if($counter == 2)
                        @php
                            $counter = 0;
                        @endphp
                    @endif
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