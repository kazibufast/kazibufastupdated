<table>
    <thead>
    <tr>
        <th></th>
        <th style="text-align: center; font-size: 14px bold;">{{ $reportsType == 'in' ? 'INCOME REPORTS' : 'EXPENSES REPORTS' }}</th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
    </tr>
    <tr>
        <th></th>
        <th style="text-align: center; font-size: 14px bold;">FOR THE MONTH OF {{ \Carbon\Carbon::parse(strtoupper($from))->format('F Y'); }}</th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
    </tr>
    <tr>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
    </tr>
    <tr>
        <th style="font-size: 14px bold;">TRANSACTION DATE</th>
        <th style="font-size: 14px bold;">PARTICULARS</th>
        <th style="font-size: 14px bold;">NOTES</th>
        <th style="font-size: 14px bold;">PAYMENT DATE</th>
        <th style="text-align: center; font-size: 14px bold;">PROCESSED BY</th>
        <th style="text-align: center; font-size: 14px bold;">AMOUNT</th>
        <th style="text-align: center; word-wrap:break-word; font-size: 14px bold;">RUNNING BALANCE</th>
    </tr>
    </thead>
    <tbody>
        @php
            $runningBalance = '0.00';
            $reportType = $reportsType == 'in' ? 'INCOME' : 'EXPENSES';
        @endphp
        @foreach($reports as $report)
            @if ($reportsType == 'in')
                {{ $runningBalance += $report->debit_amount }}
            @else
                {{ $runningBalance += $report->credit_amount }}
            @endif
            <tr>
                <td>{{ \Carbon\Carbon::parse($report->created_at)->format('F d, Y h:i A') }}</td>
                <td>{{ $report->details }}</td>
                <td>{{ $report->notes }}</td>
                <td>{{ \Carbon\Carbon::parse($report->date)->format('F d, Y h:i A') }}</td>
                <td>{{ $report->transactor->name }}</td>
                <td>
                    {{ ($report->type == "in" ? number_format($report->debit_amount, 2) : number_format($report->credit_amount, 2)) }}
                </td>
                <td>{{ number_format($runningBalance, 2) }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="5" style="text-align: center;">TOTAL {{ $reportType }} OF THE MONTH</td>
            <td>{{ number_format($runningBalance, 2) }}</td>
        </tr>
    </tbody>
</table>