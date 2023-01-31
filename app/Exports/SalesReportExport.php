<?php

namespace App\Exports;

use App\Models\CashFlow;
use Illuminate\Contracts\View\View;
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
                            ->where('date', '>=', $this->from)
                            ->where('date', '<=', $this->to)
                            // ->where('transacted_by', auth()->user()->id)
                            ->where('branch_id', env('DEFAULT_BRANCH'))
                            ->orderBy('date', 'asc')
                            ->get();
        
        return view('sales_reports.export_reports', [
            'reports' => $reports,
            'reportsType' => $this->reportsType,
            'from' => $this->from,
            'to' => $this->to,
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
