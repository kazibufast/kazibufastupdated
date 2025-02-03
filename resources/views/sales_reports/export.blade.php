<table>
    <thead>
        <tr>
            <th></th>
            <th style="text-align: center; font-size: 14px; font-weight: bold;">
                {{ $reportsType == 'in' ? 'INCOME REPORTS' : 'EXPENSES REPORTS' }}
            </th>
            <th colspan="5"></th>
        </tr>

        {{-- Date Filter Header --}}
        <tr>
            <th></th>
            <th style="text-align: center; font-size: 14px; font-weight: bold;">
                FOR THE MONTH OF 
                @if(auth()->user()->user_type == 'admin' && isset($from) && isset($to) && $from !== $to)
                    {{ \Carbon\Carbon::parse($from)->format('F d, Y') }} - {{ \Carbon\Carbon::parse($to)->format('F d, Y') }}
                @elseif(auth()->user()->user_type == 'cashier' && isset($transactionDate))
                    {{ \Carbon\Carbon::parse($transactionDate)->format('F d, Y') }}
                @else
                    {{ now()->format('F Y') }}
                @endif
            </th>
            <th colspan="5"></th>
        </tr>

        {{-- Spacing row --}}
        <tr>
            <th colspan="7"></th>
        </tr>

        {{-- Column Headers --}}
        <tr>
            <th style="font-size: 14px; font-weight: bold;">TRANSACTION DATE</th>
            <th style="font-size: 14px; font-weight: bold;">PARTICULARS</th>
            <th style="font-size: 14px; font-weight: bold;">NOTES</th>
            <th style="font-size: 14px; font-weight: bold;">PAYMENT DATE</th>
            <th style="text-align: center; font-size: 14px; font-weight: bold;">PROCESSED BY</th>
            <th style="text-align: center; font-size: 14px; font-weight: bold;">AMOUNT</th>
            <th style="text-align: center; font-size: 14px; font-weight: bold;">RUNNING BALANCE</th>
        </tr>
    </thead>

    <tbody>
        @php
            $runningBalance = 0.00;
            $reportType = $reportsType == 'in' ? 'INCOME' : 'EXPENSES';
        @endphp

        @foreach($reports as $report)
            @php
                $runningBalance += $reportsType == 'in' ? $report->debit_amount : -$report->credit_amount;
            @endphp

            <tr>
                <td>{{ \Carbon\Carbon::parse($report->created_at)->format('F d, Y h:i A') }}</td>
                <td>{{ $report->details }}</td>
                <td>{{ $report->notes }}</td>
                <td>{{ \Carbon\Carbon::parse($report->date)->format('F d, Y h:i A') }}</td>
                <td>{{ $report->transactor->name }}</td>
                <td>{{ number_format($reportsType == 'in' ? $report->debit_amount : $report->credit_amount, 2) }}</td>
                <td>{{ number_format($runningBalance, 2) }}</td>
            </tr>
        @endforeach

        {{-- Summary Row --}}
        <tr>
            <td colspan="5" style="text-align: center; font-weight: bold;">
                TOTAL {{ strtoupper($reportType) }} OF THE MONTH
            </td>
            <td style="font-weight: bold;">{{ number_format($runningBalance, 2) }}</td>
            <td></td>
        </tr>
    </tbody>
</table>
