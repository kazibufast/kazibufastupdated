@extends('layouts.master')
@section('title', 'Dashboard')

@section('content')
<div class="col-lg-12">
    <div class="single_element">
        <div class="quick_activity">
            <div class="row">
                <div class="col-12">
                    @if(\Auth::user()->user_type == 'admin')
                    <div class="quick_activity_wrap">
                        <div class="single_quick_activity">
                            <h4>Total Collectible</h4>
                            <h3>₱ <span class="counter">{{ number_format($total_collectible, 2) }}</span> </h3>
                        </div>
                        <div class="single_quick_activity">
                            <h4>Total Collection</h4>
                            <h3>₱ <span class="counter">{{ number_format($total_collection, 2) }}</span> </h3>
                        </div>
                        <div class="single_quick_activity">
                            <h4>Total Monthly Collectible</h4>
                            <h3>₱ <span class="counter">{{ number_format($total_monthly_collectible, 2) }}</span> </h3>
                        </div>
                        <div class="single_quick_activity">
                            <h4>Total Monthly Collection</h4>
                            <h3>₱ <span class="counter">{{ number_format($total_monthly_collection, 2) }}</span> </h3>
                        </div>
                    </div>
                    @endif

                    <div class="quick_activity_wrap">
                        <div class="single_quick_activity">
                            <h4>Active Clients</h4>
                            <h3>👤 <span class="counter">{{ number_format($clients) }}</span> </h3>
                        </div>
                        <div class="single_quick_activity">
                            <h4>Active Subscriptions</h4>
                            <h3>🎫 <span class="counter">{{ number_format($subscriptions) }}</span> </h3>
                        </div>
                        @if(\Auth::user()->user_type == 'admin')
                        <div class="single_quick_activity">
                            <h4>Total Cash In</h4>
                            <h3>₱ <span class="counter">{{ number_format($cash_in, 2) }}</span> </h3>
                        </div>
                        <div class="single_quick_activity">
                            <h4>Total Cash Out</h4>
                            <h3>₱ <span class="counter">{{ number_format($cash_out, 2) }}</span> </h3>
                        </div>
                        
                       @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection