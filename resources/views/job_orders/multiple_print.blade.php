@extends('layouts.master')
@section('title', 'Job Order Multiple Print')

@section('content')
<div class="col-4">
    <div class="QA_section card mb-4">
        <div class="card-body">
            <div class="white_box_tittle list_header">
                <h4>Job Order Multiple Print </h4>
                <button class="btn btn-info float-right" id="print"><i class="fa fa-print"></i>Print</button>

            </div>
        </div>
    </div>
</div>
<div class="col-8">
    <div class="QA_section card">
        <div class="card-body">
            <div class="printableArea" style="background: #fff;">
                @foreach($job_orders as $job_order)
                    <table style="width: 100%; margin-top: 100px;">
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
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center;">
                                <h4 class="font-weight-bold">JOB ORDER</h4>
                            </td>
                        </tr>
                    </table>
                    <div class="p-5 pt-3">
                        <table class="table table-bordered">
                            <tr>
                                <td style="width: 20%;" class="text-dark">Account Number: </td>
                                <td class="font-weight-bold">{{ $job_order->subscription->subscription_id }}</td>
                                <td style="width: 20%;" class="text-dark">Account Name: </td>
                                <td class="font-weight-bold">{{ $job_order->subscription->user->name }}</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">Plan: </td>
                                <td class="font-weight-bold">{{ $job_order->subscription->plan->name . ' ' . $job_order->subscription->plan->description }}</td>
                                <td style="width: 20%;" class="text-dark">Application Date: </td>
                                <td class="font-weight-bold">{{ \Carbon\Carbon::parse($job_order->transaction_date)->format('F d, Y') }}</td>
                            </tr>
                                
                            <tr>
                                <td style="width: 20%;" class="text-dark">Connection Type: </td>
                                <td class="font-weight-bold" @if($job_order->type == 'wireless') colspan="3" @endif>{{ ucfirst($job_order->type) }}</td>
                                @if($job_order->type == 'wired')
                                <td style="width: 20%;" class="text-dark">LCP NO: </td>
                                <td class="font-weight-bold">{{ $job_order->lcp_no }}</td>
                                @endif
                            </tr>
                            @if($job_order->type == 'wired')
                            <tr>
                                <td style="width: 20%;" class="text-dark">IP Address: </td>
                                <td class="font-weight-bold">{{ $job_order->ip_address }}</td>
                                <td style="width: 20%;" class="text-dark">MAC Address: </td>
                                <td class="font-weight-bold" colspan="3">{{ $job_order->mac_address }}</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">NAP NO: </td>
                                <td class="font-weight-bold">{{ $job_order->nap_no }}</td>
                                <td style="width: 20%;" class="text-dark">PORT NO: </td>
                                <td class="font-weight-bold">{{ $job_order->port_no }}</td>
                            </tr>
                            <tr>
                                
                                <td style="width: 20%;" class="text-dark">SPAN NO: </td>
                                <td class="font-weight-bold">{{ $job_order->span_no }}</td>
                                <td style="width: 20%;" class="text-dark">OLT QUEUE: </td>
                                <td class="font-weight-bold" colspan="3">{{ $job_order->olt_queue }}</td>
                            </tr>
                            @endif
                            @if($job_order->type == 'wireless')
                            <tr>
                                <td style="width: 20%;" class="text-dark">IP Address: </td>
                                <td class="font-weight-bold">{{ $job_order->ip_address }}</td>
                                <td style="width: 20%;" class="text-dark">MAC Address: </td>
                                <td class="font-weight-bold" colspan="3">{{ $job_order->mac_address }}</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">Device Use: </td>
                                <td class="font-weight-bold">{{ $job_order->device_use }}</td>
                                <td style="width: 20%;" class="text-dark">PPPoE Name: </td>
                                <td class="font-weight-bold" colspan="3">{{ $job_order->pppoe_name }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td style="width: 20%;" class="text-dark">Contact No.: </td>
                                <td class="font-weight-bold">{{  $job_order->subscription->user->mobile_number }}</td>
                                <td style="width: 20%;" class="text-dark">Installation Address: </td>
                                <td class="font-weight-bold">{{  $job_order->subscription->installation_address }}</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">Installed By: </td>
                                <td class="font-weight-bold" colspan="3">{{  $job_order->installed_by }}</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">Activated By: </td>
                                <td class="font-weight-bold" colspan="3">@if($job_order->activator) {{ $job_order->activator->name }} @endif</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">Activation Date: </td>
                                <td class="font-weight-bold" colspan="3">@if($job_order->activation_date) {{ \Carbon\Carbon::parse($job_order->activation_date)->format('F d, Y') }} @endif</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">Remarks: </td>
                                <td class="font-weight-bold" colspan="3">{{ $job_order->remarks }}</td>
                            </tr>
                        </table>
                    </div>
                    <hr style="border-top: 1px dashed #000;">
                    <table style="width: 100%; margin-top: 50px;">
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
                                <h4 class="font-weight-bold">ACCEPTANCE FORM</h4>
                            </td>
                        </tr>
                    </table>
                    <div class="p-5 pt-3">
                        <table class="table table-bordered">
                            <tr>
                                <td style="width: 20%;" class="text-dark">Account Number: </td>
                                <td class="font-weight-bold">{{ $job_order->subscription->subscription_id }}</td>
                                <td style="width: 20%;" class="text-dark">Account Name: </td>
                                <td class="font-weight-bold">{{ $job_order->subscription->user->name }}</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">Plan: </td>
                                <td class="font-weight-bold">{{ $job_order->subscription->plan->name . ' ' . $job_order->subscription->plan->description }}</td>
                                <td style="width: 20%;" class="text-dark">Application Date: </td>
                                <td class="font-weight-bold">{{ \Carbon\Carbon::parse($job_order->transaction_date)->format('F d, Y') }}</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">Installation Date: </td>
                                <td class="font-weight-bold">@if($job_order->installed_date) {{ \Carbon\Carbon::parse($job_order->installed_date)->format('F d, Y') }} @endif</td>
                                <td style="width: 20%;" class="text-dark">Installed By: </td>
                                <td class="font-weight-bold">@if($job_order->installed_by) {{ $job_order->installed_by }} @endif</td>
                            </tr>
                            <tr>
                                <td style="width: 20%;" class="text-dark">Activation Date: </td>
                                <td class="font-weight-bold">@if($job_order->activation_date) {{ \Carbon\Carbon::parse($job_order->activation_date)->format('F d, Y') }} @endif</td>
                                <td style="width: 20%;" class="text-dark">Activated By: </td>
                                <td class="font-weight-bold">@if($job_order->activator) {{ $job_order->activator->name }} @endif</td>
                            </tr>
                        </table>
                        <br><br><br>
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 60%;"></td>
                                <td>
                                    <h5 class="text-center" style="border-top: 1px solid #000;">Client Signature</h5>
                                </td>
                            </tr>
                        </table>
                    </div>

                @endforeach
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

        $('#status').change(function(){
            var val = $('#status option:selected').val();

            if(val == 'for-installation'){
                $('#installationForm').removeAttr('hidden');
                $('#installationForm input').attr('required', true);
                
                $('#endForm').attr('hidden', true);
                $('#endForm input').removeAttr('required');
            }

            if(val == 'installed'){
                $('#installedForm').removeAttr('hidden');
                $('#installedForm input').attr('required', true);
                $('#installedByForm').removeAttr('hidden');
                $('#installedByForm input').attr('required', true);
                
                $('#endForm').attr('hidden', true);
                $('#endForm input').removeAttr('required');
            }

            if(val == 'ended'){
                $('#endForm').removeAttr('hidden');
                $('#endForm input').attr('required', true);
                
                $('#installationForm').attr('hidden', true);
                $('#installationForm input').removeAttr('required');

                $('#installedForm').attr('hidden', true);
                $('#installedForm input').removeAttr('required');
                $('#installedByForm').attr('hidden', true);
                $('#installedByForm input').removeAttr('required');
            }
        });
    });
</script>
@endsection