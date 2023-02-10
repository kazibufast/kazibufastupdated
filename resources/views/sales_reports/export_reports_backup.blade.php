<table>
    <thead>
    <tr>
        <th></th>
        <th style="text-align: center; font-size: 14px bold;">CASH {{ strtoupper($reportsType) }} FLOWS</th>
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
    </tr>
    <tr>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
    </tr>
    <tr>
        <th rowspan="2" style="font-size: 14px bold;">DATE</th>
        <th rowspan="2" style="font-size: 14px bold;">PARTICULARS</th>
        <th colspan="2" style="text-align: center; font-size: 14px bold;">CASH ON HAND</th>
        <th rowspan="2" style="text-align: center; word-wrap:break-word; font-size: 14px bold;">RUNNING BALANCE</th>
    </tr>
    <tr>
        <th style="text-align: center;">ADMIN</th>
        <th style="text-align: center;">GREG</th>
    </tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        @php
            // $user = '';
            // $userBalance = '0.00';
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
                <td>{{ \Carbon\Carbon::parse($report->date)->format('F d, Y') }}</td>
                <td>{{ $report->details }}</td>
                @if ($report->transacted_by == 1)
                    <td>
                        {{ ($report->type == "in" ? number_format($report->debit_amount, 2) : number_format($report->credit_amount, 2)) }}
                    </td>
                    <td></td>
                @else
                    <td></td>   
                    <td>
                        {{ ($report->type == "in" ? number_format($report->debit_amount, 2) : number_format($report->credit_amount, 2)) }}
                    </td>
                @endif
                <td>{{ number_format($runningBalance, 2) }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="2" style="text-align: center;">TOTAL {{ $reportType }} OF THE MONTH</td>
            <td>{{ number_format($adminIncomeBalance, 2)}}</td>
            <td>{{ number_format($partnerIncomeBalance, 2)}}</td>
            <td>{{ number_format($runningBalance, 2) }}</td>
        </tr>
    </tbody>
</table>