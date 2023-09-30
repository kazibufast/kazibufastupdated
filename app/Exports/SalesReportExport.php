<?php

namespace App\Exports;

use App\Models\CashFlow;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesReportExport implements FromView, ShouldAutoSize, WithStyles
{
    private $reportsType;
    private $from;
    private $to;

    public function __construct($reportsType, $from, $to)
    {
        $this->reportsType = $reportsType;
        $this->from = $from;
        $this->to = $to;
    }

    public function view(): View
    {
        $reports = CashFlow::where('type', $this->reportsType)
                            ->where('created_at', '>=', $this->from)
                            ->where('created_at', '<=', $this->to)
                            // ->where('transacted_by', auth()->user()->id)
                            ->where('branch_id', env('DEFAULT_BRANCH'))
                            ->orderBy('created_at', 'asc')
                            ->get();

        // $adminIncomeBalance = DB::table('cash_flows')
        //                     ->select('cash_flows.*', 'users.name')
        //                     ->where('cash_flows.type', $this->reportsType)
        //                     ->where('cash_flows.date', '>=', $this->from)
        //                     ->where('cash_flows.date', '<=', $this->to)
        //                     ->where('cash_flows.transacted_by', '1')
        //                     ->where('cash_flows.branch_id', env('DEFAULT_BRANCH'))
        //                     ->orderBy('cash_flows.date', 'asc')
        //                     ->sum('cash_flows.debit_amount');

        // $partnerIncomeBalance = DB::table('cash_flows')
        //                     ->select('cash_flows.*', 'users.name')
        //                     ->where('cash_flows.type', $this->reportsType)
        //                     ->where('cash_flows.date', '>=', $this->from)
        //                     ->where('cash_flows.date', '<=', $this->to)
        //                     ->where('cash_flows.transacted_by','!=', '1')
        //                     ->where('cash_flows.branch_id', env('DEFAULT_BRANCH'))
        //                     ->orderBy('cash_flows.date', 'asc')
        //                     ->sum('cash_flows.debit_amount');

        return view('sales_reports.export', [
            'reports' => $reports,
            'reportsType' => $this->reportsType,
            'from' => $this->from,
            'to' => $this->to,
            // 'adminIncomeBalance' => $adminIncomeBalance,
            // 'partnerIncomeBalance' => $partnerIncomeBalance,
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1    => ['font' => [
                            'bold' => true,
                            'size' => 16,
                        ]
                    ],

            // Styling a specific cell by coordinate.
            // 'B2' => ['font' => ['italic' => true]],

            // Styling an entire column.
            'D'  => [
                'alignment' => ['horizontal' => 'right']
            ],
            'E'  => [
                'alignment' => ['horizontal' => 'right']
            ],
        ];
    }
}
