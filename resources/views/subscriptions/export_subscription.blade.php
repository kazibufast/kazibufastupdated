<table>
    <thead>
    <tr>
        <th colspan="7" style="text-align: center; font-size: 14px bold;">KAZIBUFASTNET {{ strtoupper($status) }} SUBSCRIPTIONS</th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
    </tr>
    <tr>
        <th style="text-align: center; word-wrap:break-word; font-size: 14px bold;">ACCOUNT NUMBER</th>
        <th style="text-align: center; word-wrap:break-word; font-size: 14px bold;">NAME</th>
        <th style="text-align: center; word-wrap:break-word; font-size: 14px bold;">DATE CREATED</th>
        <th style="text-align: center; word-wrap:break-word; font-size: 14px bold;">DATE ACTIVATED</th>
        <th style="text-align: center; word-wrap:break-word; font-size: 14px bold;">PLAN</th>
        <th style="text-align: center; word-wrap:break-word; font-size: 14px bold;">INSTALLATION FEE</th>
        <th style="text-align: center; word-wrap:break-word; font-size: 14px bold;">OTHER FEE</th>
    </tr>
    </thead>
    <tbody>
        @foreach ($subscriptions as $subscription)
            <tr>
                <td style="text-align: left;">{{ $subscription->subscription_id }}</td>
                <td>{{ $subscription->user->name }}</td>
                <td>{{ \Carbon\Carbon::parse($subscription->created_at)->format('F d, Y h:i A') }}</td>
                <td>{{($subscription->start_date ? \Carbon\Carbon::parse($subscription->start_date)->format('F d, Y') : '' ) }}</td>
                <td>{{ $subscription->plan->name }}</td>
                <td style="text-align: left;">{{ ($subscription->installation_fee ? number_format($subscription->installation_fee, 2) : '' )}}</td>
                <td style="text-align: left;">{{ ($subscription->other_fee ? number_format($subscription->other_fee, 2) : '' )}}</td>
            </tr>
        @endforeach
    </tbody>
</table>