@extends('layouts.master')
@section('title', 'Update Job Order')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Job Order Form</h4>
        </div>
        <form method="POST" action="{{ url('job-orders/update', $job_order->id) }}" class="mb-5">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="subsID">Account No.</label>
                    <input type="text" readonly class="form-control @error('subscription_id') is-invalid @enderror" name="subscription_id" id="subsID" value="{{ old('subscription_id', $subscription->subscription_id) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="clientName">Client</label>
                    <input type="text" readonly class="form-control @error('client') is-invalid @enderror" name="client" id="clientName" value="{{ old('client', $subscription->user->name) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="planName">Plan</label>
                    <input type="text" readonly class="form-control @error('plan') is-invalid @enderror" name="plan" id="planName" value="{{ old('plan', $subscription->plan->name) }}">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="transactionDate">Transaction Date</label>
                    <input type="date" class="form-control @error('transaction_date') is-invalid @enderror" name="transaction_date" id="transactionDate" value="{{ old('transaction_date', $job_order->transaction_date) }}">
                    @error('transaction_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="type">Connection Type</label>
                    <select class="form-control @error('type') is-invalid @enderror" name="type" id="type">
                        <option value="" disabled selected>Select connection type</option>
                        <option value="wireless" {{ old('type', $job_order->type) == 'wireless' ? 'selected' : '' }}>Wireless</option>
                        <option value="wired" {{ old('type', $job_order->type) == 'wired' ? 'selected' : '' }}>Wired</option>
                    </select>
                    @error('type')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div id="wirelessForm" @if(!old('type', $job_order->type)) hidden @endif @if(old('type', $job_order->type) == 'wired') hidden @endif>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="deviceUse">Device Use</label>
                        <input type="text" class="form-control @error('device_use') is-invalid @enderror" placeholder="Enter device use" name="device_use" id="deviceUse" value="{{ old('device_use', $job_order->device_use) }}">
                        @error('device_use')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="ipAddress">IP Address</label>
                        <input type="text" class="form-control @error('ip_address_wireless') is-invalid @enderror" placeholder="Enter IP address" name="ip_address_wireless" id="ipAddress" value="{{ old('ip_address_wireless', $job_order->ip_address) }}">
                        @error('ip_address_wireless')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="macAddress">MAC Address</label>
                        <input type="text" class="form-control @error('mac_address_wireless') is-invalid @enderror" placeholder="Enter MAC address" name="mac_address_wireless" id="macAddress" value="{{ old('mac_address_wireless', $job_order->mac_address) }}">
                        @error('mac_address_wireless')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="PPPoEName">PPPoE Name</label>
                        <input type="text" class="form-control @error('pppoe_name') is-invalid @enderror" placeholder="Enter PPPoE Name" name="pppoe_name" id="PPPoEName" value="{{ old('pppoe_name', $job_order->pppoe_name) }}">
                        @error('pppoe_name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
            </div>

            <div id="wiredForm" @if(!old('type', $job_order->type)) hidden @endif @if(old('type', $job_order->type) == 'wireless') hidden @endif>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="ipAddress">IP Address</label>
                        <input type="text" class="form-control @error('ip_address') is-invalid @enderror" placeholder="Enter IP address" name="ip_address" id="ipAddress" value="{{ old('ip_address', $job_order->ip_address) }}">
                        @error('ip_address')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="macAddress">MAC Address</label>
                        <input type="text" class="form-control @error('mac_address') is-invalid @enderror" placeholder="Enter MAC address" name="mac_address" id="macAddress" value="{{ old('mac_address', $job_order->mac_address) }}">
                        @error('mac_address')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="lcpNo">LCP No.</label>
                        <input type="text" class="form-control @error('lcp_no') is-invalid @enderror" placeholder="Enter LCP No" name="lcp_no" id="lcpNo" value="{{ old('lcp_no', $job_order->lcp_no) }}">
                        @error('lcp_no')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="napNo">NAP No.</label>
                        <input type="text" class="form-control @error('nap_no') is-invalid @enderror" placeholder="Enter NAP No" name="nap_no" id="napNo" value="{{ old('nap_no', $job_order->nap_no) }}">
                        @error('nap_no')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="portNo">PORT No.</label>
                        <input type="text" class="form-control @error('port_no') is-invalid @enderror" placeholder="Enter PORT No" name="port_no" id="portNo" value="{{ old('port_no', $job_order->port_no) }}">
                        @error('port_no')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="spanNo">SPAN No.</label>
                        <input type="text" class="form-control @error('span_no') is-invalid @enderror" placeholder="Enter SPAN No" name="span_no" id="spanNo" value="{{ old('span_no', $job_order->span_no) }}">
                        @error('span_no')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="oltQueue">OLT QUEUE</label>
                        <input type="text" class="form-control @error('olt_queue') is-invalid @enderror" placeholder="Enter OLT Queue" name="olt_queue" id="oltQueue" value="{{ old('olt_queue', $job_order->olt_queue) }}">
                        @error('olt_queue')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="remarks">Remarks</label>
                    <input type="text" class="form-control @error('remarks') is-invalid @enderror" placeholder="Enter remarks" name="remarks" id="remarks" value="{{ old('remarks', $job_order->remarks) }}">
                    @error('remarks')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>
           

            <a href="{{ url('job-orders/view', $job_order->id) }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        $('#type').change(function(){
            var val = $('#type option:selected').val();

            if(val == 'wireless'){
                $('#wirelessForm').removeAttr('hidden');
                $('#wiredForm').attr('hidden', true);
            }else{
                $('#wiredForm').removeAttr('hidden');
                $('#wirelessForm').attr('hidden', true);
            }
        });
    });    
</script>
@endsection