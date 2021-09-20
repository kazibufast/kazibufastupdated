@extends('layouts.master')
@section('title', 'Add New Job Order')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Job Order Form</h4>
        </div>
        <form method="POST" action="{{ url('job-orders/store', $subscription->id) }}" class="mb-5">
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
                    <label for="transactionDate">Application Date</label>
                    <input type="date" class="form-control @error('transaction_date') is-invalid @enderror" name="transaction_date" id="transactionDate" value="{{ old('transaction_date', $subscription->transaction_date) }}">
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
                        <option value="wireless" {{ old('type') == 'wireless' ? 'selected' : '' }}>Wireless</option>
                        <option value="wired" {{ old('type') == 'wired' ? 'selected' : '' }}>Wired</option>
                    </select>
                    @error('type')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>

            <div id="wirelessForm" @if(!old('type')) hidden @endif @if(old('type') == 'wired') hidden @endif>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="deviceUse">Device Use</label>
                        <input type="text" class="form-control @error('device_use') is-invalid @enderror" placeholder="Enter device use" name="device_use" id="deviceUse" value="{{ old('device_use') }}">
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
                        <input type="text" class="form-control @error('ip_address_wireless') is-invalid @enderror" placeholder="Enter IP address" name="ip_address_wireless" id="ipAddress" value="{{ old('ip_address_wireless') }}">
                        @error('ip_address_wireless')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="macAddres">MAC Address</label>
                        <input type="text" class="form-control @error('mac_address_wireless') is-invalid @enderror" placeholder="Enter MAC address" name="mac_address_wireless" id="macAddres" value="{{ old('mac_address_wireless') }}">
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
                        <input type="text" class="form-control @error('pppoe_name') is-invalid @enderror" placeholder="Enter PPPoE Name" name="pppoe_name" id="PPPoEName" value="{{ old('pppoe_name') }}">
                        @error('pppoe_name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
            </div>

            <div id="wiredForm" @if(!old('type')) hidden @endif @if(old('type') == 'wireless') hidden @endif>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="ipAddress">IP Address</label>
                        <input type="text" class="form-control @error('ip_address') is-invalid @enderror" placeholder="Enter IP address" name="ip_address" id="ipAddress" value="{{ old('ip_address') }}">
                        @error('ip_address')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="macAddres">MAC Address</label>
                        <input type="text" class="form-control @error('mac_address') is-invalid @enderror" placeholder="Enter MAC address" name="mac_address" id="macAddres" value="{{ old('mac_address') }}">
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
                        <input type="text" class="form-control @error('lcp_no') is-invalid @enderror" placeholder="Enter LCP No" name="lcp_no" id="lcpNo" value="{{ old('lcp_no') }}">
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
                        <input type="text" class="form-control @error('nap_no') is-invalid @enderror" placeholder="Enter NAP No" name="nap_no" id="napNo" value="{{ old('nap_no') }}">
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
                        <input type="text" class="form-control @error('port_no') is-invalid @enderror" placeholder="Enter PORT No" name="port_no" id="portNo" value="{{ old('port_no') }}">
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
                        <input type="text" class="form-control @error('span_no') is-invalid @enderror" placeholder="Enter SPAN No" name="span_no" id="spanNo" value="{{ old('span_no') }}">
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
                        <input type="text" class="form-control @error('olt_queue') is-invalid @enderror" placeholder="Enter OLT Queue" name="olt_queue" id="oltQueue" value="{{ old('olt_queue') }}">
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
                    <input type="text" class="form-control @error('remarks') is-invalid @enderror" placeholder="Enter remarks" name="remarks" id="remarks" value="{{ old('remarks') }}">
                    @error('remarks')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
            </div>


           

            <a href="{{ url('subscriptions/view', $subscription->id) }}" class="btn btn-secondary mt-3">Cancel</a>
            <button type="submit" class="btn btn-primary mt-3">Save</button>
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