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
    private $transactionDate;
    private $userType;
    private $branchId;

    public function __construct($reportsType, $from, $to, $transactionDate, $userType)
    {
        $this->reportsType = $reportsType;
        $this->from = $from;
        $this->to = $to;
        $this->transactionDate = $transactionDate;
        $this->userType =  $userType;
        $this->branchId = env('DEFAULT_BRANCH');
    }

    public function view(): View
    {
        // Apply filters based on user type
        $query = CashFlow::where('type', $this->reportsType)
                        ->where('branch_id', $this->branchId)
                        ->orderBy('created_at', 'asc');

        if ($this->userType === 'admin') {
            $query->whereBetween('created_at', [$this->from, $this->to]);
        } elseif ($this->userType === 'cashier') {
            $query->whereDate('created_at', $this->transactionDate);
        }

        $reports = $query->get();

        return view('sales_reports.export', [
            'reports' => $reports,
            'reportsType' => $this->reportsType,
            'from' => $this->from,
            'to' => $this->to,
            'transactionDate' => $this->transactionDate,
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
