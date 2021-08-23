@extends('layouts.master')
@section('title', 'Dashboard')

@section('content')
<div class="col-lg-12">
    <div class="single_element">
        <div class="quick_activity">
            <div class="row">
                <div class="col-12">
                    <div class="quick_activity_wrap">
                        <div class="single_quick_activity">
                            <h4>Active Clients</h4>
                            <h3>👤 <span class="counter">1,79,000</span> </h3>
                        </div>
                        <div class="single_quick_activity">
                            <h4>Total Income</h4>
                            <h3>₱ <span class="counter">5,79,000</span> </h3>
                        </div>
                        <div class="single_quick_activity">
                            <h4>Total Expences</h4>
                            <h3>₱ <span class="counter">79,000</span> </h3>
                        </div>
                        <div class="single_quick_activity">
                            <h4>Cash on Hand</h4>
                            <h3>₱ <span class="counter">92,000</span> </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection