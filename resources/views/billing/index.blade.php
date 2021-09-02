@extends('layouts.master')
@section('title', 'Billing')

@section('content')
<div class="col-12">
    <div class="QA_section">
        <div class="white_box_tittle list_header">
            <h4>Billing</h4>
        </div>

        <div class="QA_table mb-5">
            <table class="table billing_table">
                <thead>
                    <tr>
                        <th scope="col">Account #</th>
                        <th scope="col">Account Name</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Due Date</th>
                        <th scope="col">Amount Due</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($billings as $billing)
                        <tr>
                            <th scope="row"> <a href="#" class="question_content text-dark font-weight-bold"> {{ $billing->subscription->subscription_id }}</a></th>
                            <td class="text-dark font-weight-bold">{{ $billing->subscription->user->name }}</td>
                            <td class="text-dark font-weight-bold">{{ $billing->subscription->plan->name }}</td>
                            <td class="text-dark font-weight-bold">{{ \Carbon\Carbon::parse($billing->due_date)->format('F d, Y') }}</td>
                            <td class="text-dark font-weight-bold">{{ number_format($billing->amount_due, 2) }}</td>
                            <td class="text-dark"><a href="{{ url('billing/pay', $billing->id) }}" class="btn btn-primary text-white">Pay</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function(){
        if ($('.billing_table').length) {
            $('.billing_table').DataTable({
                bLengthChange: false,
                "bDestroy": true,
                language: {
                    search: "<i class='ti-search'></i>",
                    searchPlaceholder: 'Quick Search',
                    paginate: {
                        next: "<i class='ti-arrow-right'></i>",
                        previous: "<i class='ti-arrow-left'></i>"
                    }
                },
                columnDefs: [{
                    visible: false
                }],
                responsive: true,
                searching: true,
                ordering: false,
            });
        }
        
    });
</script>
@endsection