@extends('layouts.master')
@section('title', 'Job Order Details')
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
                <h4>Job Order </h4>
                <a href="{{ url('job-orders/edit', $job_order->id) }}">Edit Job Order</a>
            </div>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>Info!</strong> Click blue texts to view details.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div> 
            <table style="width: 100%;" class="mb-4">
                <tr>
                    <td style="width: 40%;"><h5>Account No.:</h5></td>
                    <td><h5 class="font-weight-bold"><a href="{{ url('subscriptions/view', $subscription->id) }}">{{ $subscription->subscription_id }}</a></h5></td>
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
                            @if($job_order->status == 'installed') text-success @endif
                            @if($job_order->status == 'for-installation') text-secondary @endif
                            @if($job_order->status == 'pending') text-warning @endif
                            @if($job_order->status == 'cancelled') custom-status-cancelled @endif
                            @if($job_order->status == 'ended') text-danger @endif
                        ">
                            {{ ucfirst($job_order->status) }}
                        </h5>
                    </td>
                </tr>
                <tr>
                    <td><h5>Application Date:</h5></td>
                    <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($job_order->transacton_date)->format('F d, Y') }}</h5></td>
                </tr>
                <tr>
                    <td><h5>Connection Type:</h5></td>
                    <td><h5 class="font-weight-bold">{{ ucfirst($job_order->type) }}</h5></td>
                </tr>
                @if($job_order->for_installation_date)
                    <tr>
                        <td><h5>For Installation Date:</h5></td>
                        <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($job_order->for_installation_date)->format('F d, Y') }}</h5></td>
                    </tr>
                @endif
                <tr>
                    <td><h5>Instalaltion Address:</h5></td>
                    <td><h5 class="font-weight-bold">{{ $job_order->subscription->installation_address }}</h5></td>
                </tr>
                @if($job_order->installed_date)
                    <tr>
                        <td><h5>Installed Date:</h5></td>
                        <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($job_order->installed_date)->format('F d, Y') }}</h5></td>
                    </tr>
                    <tr>
                        <td><h5>Installed By:</h5></td>
                        <td><h5 class="font-weight-bold">{{ $job_order->installed_by }}</h5></td>
                    </tr>
                @endif
                @if($job_order->end_date)
                    <tr>
                        <td><h5>Ended Date:</h5></td>
                        <td><h5 class="font-weight-bold">{{ \Carbon\Carbon::parse($job_order->end_date)->format('F d, Y') }}</h5></td>
                    </tr>
                @endif
            </table>
            @if($job_order->status != 'installed' && $job_order->status !== 'cancelled')
                <hr>
                <hr>
                <h4>Update Job Order Status</h4>
                <form class="mt-4" action="{{ url('job-orders/update-status', $job_order->id) }}" method="post">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-12">
                            <label for="remarks">Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="" selected disabled>Select Status</option>
                                @if($job_order->status == 'pending')
                                    <option value="for-installation">For Installation</option>
                                    <option value="cancelled">Cancel</option>
                                    <option value="ended">End Subscription</option>
                                @endif

                                @if($job_order->status == 'for-installation')
                                    <option value="installed">Installed</option>
                                    <option value="cancelled">Cancel</option>
                                    <option value="ended">End Subscription</option>
                                @endif

                                @if($job_order->status == 'installed')
                                    <option value="cancelled">Cancel</option>
                                    <option value="ended">End Subscription</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    @if($job_order->status == 'pending')
                    <div class="form-row" id="installationForm" hidden>
                        <div class="form-group col-12">
                            <label for="fid">For Installation Date</label>
                            <input type="date" name="for_installation_date" class="form-control">
                        </div>
                    </div>
                    <div class="form-row" id="endForm" hidden>
                        <div class="form-group col-12">
                            <label for="ed">End Date</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                    @endif
                    @if($job_order->status == 'for-installation')
                    <div class="form-row" id="installedForm" hidden>
                        <div class="form-group col-12">
                            <label for="id">Installed Date</label>
                            <input type="date" name="installed_date" class="form-control">
                        </div>
                    </div>
                    <div class="form-row" id="installedByForm" hidden>
                        <div class="form-group col-12">
                            <label for="id">Installed By</label>
                            <input type="text" name="installed_by" placeholder="Enter installer name" class="form-control">
                        </div>
                    </div>
                    <div class="form-row" id="endForm" hidden>
                        <div class="form-group col-12">
                            <label for="ed">End Date</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                    @endif
                    <button type="submit" class="btn btn-primary mt-3">Update</button>
                </form>
            @endif

            @if($job_order->status == 'installed' && $subscription->status == 'for-activation')
                <h5 class="font-weight-bold">Your subscription is ready for activation. <a href="{{ url('subscriptions/view', $subscription->id) }}">Activate Now</a></h5>
            @endif

            @if($job_order->status == 'installed' && $subscription->status == 'active')
                <a href="{{ url('subscriptions/view', $subscription->id) }}" class="btn btn-primary">View Subscription</a>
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
                            <h4 class="font-weight-bold">JOB ORDER</h4>
                        </td>
                    </tr>
                </table>
                <div class="p-5 pt-3">
                    <table class="table table-bordered">
                        <tr>
                            <td style="width: 20%;" class="text-dark">Account Number: </td>
                            <td class="font-weight-bold">{{ $subscription->subscription_id }}</td>
                            <td style="width: 20%;" class="text-dark">Account Name: </td>
                            <td class="font-weight-bold">{{ $subscription->user->name }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%;" class="text-dark">Contact No.: </td>
                            <td class="font-weight-bold">{{ $subscription->user->mobile_number }}</td>
                            <td style="width: 20%;" class="text-dark">Application Date: </td>
                            <td class="font-weight-bold">{{ \Carbon\Carbon::parse($job_order->transaction_date)->format('F d, Y') }}</td>
                        </tr>
                            
                        <tr>
                            <td style="width: 20%;" class="text-dark">Plan: </td>
                            <td class="font-weight-bold">{{ $subscription->plan->name . ' ' . $subscription->plan->description }}</td>
                            <td style="width: 20%;" class="text-dark">Connection Type: </td>
                            <td class="font-weight-bold">{{ ucfirst($job_order->type) }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%;" class="text-dark">IP Address: </td>
                            <td class="font-weight-bold">{{ $job_order->ip_address }}</td>
                            <td style="width: 20%;" class="text-dark">MAC Address: </td>
                            <td class="font-weight-bold">{{ $job_order->mac_address }}</td>
                        </tr>
                        @if($job_order->type == 'wired')
                        <tr>
                            <td style="width: 20%;" class="text-dark">LCP NO: </td>
                            <td class="font-weight-bold" colspan="3">{{ $job_order->lcp_no }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%;" class="text-dark">NAP NO: </td>
                            <td class="font-weight-bold" colspan="3">{{ $job_order->nap_no }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%;" class="text-dark">PORT NO: </td>
                            <td class="font-weight-bold" colspan="3">{{ $job_order->port_no }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%;" class="text-dark">SPAN NO: </td>
                            <td class="font-weight-bold" colspan="3">{{ $job_order->span_no }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%;" class="text-dark">OLT QUEUE: </td>
                            <td class="font-weight-bold" colspan="3">{{ $job_order->olt_queue }}</td>
                        </tr>
                        @endif
                        @if($job_order->type == 'wireless')
                        <tr>
                            <td style="width: 20%;" class="text-dark">Device Use: </td>
                            <td class="font-weight-bold" colspan="3">{{ $job_order->device_use }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%;" class="text-dark">PPPoE Name: </td>
                            <td class="font-weight-bold" colspan="3">{{ $job_order->pppoe_name }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td style="width: 20%;" class="text-dark">Installation Address: </td>
                            <td class="font-weight-bold" colspan="3">{{  $job_order->subscription->installation_address }}</td>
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
                            <td class="font-weight-bold">{{ $subscription->subscription_id }}</td>
                            <td style="width: 20%;" class="text-dark">Account Name: </td>
                            <td class="font-weight-bold">{{ $subscription->user->name }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%;" class="text-dark">Plan: </td>
                            <td class="font-weight-bold">{{ $subscription->plan->name . ' ' . $subscription->plan->description }}</td>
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