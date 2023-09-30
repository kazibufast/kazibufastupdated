<?php

namespace App\Exports;

use App\Models\Subscription;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SubscriptionsExport implements FromView, ShouldAutoSize, WithStyles
{
    private $status;

    public function __construct($status) 
    {
            $this->status = $status;
    }

    public function view() : View 
    {
        $subscriptions = Subscription::where('branch_id', env('DEFAULT_BRANCH'))
                                    ->when($this->status !== 'all', function ($query) {
                                        $query->where('status', $this->status);
                                    })
                                    ->whereHas('user')
                                    ->orderBy('transaction_date', 'desc')
                                    ->get();

        return view('subscriptions.export_subscription', [
            'subscriptions' => $subscriptions,
            'status' => $this->status,
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        return [

            // Style the first row as bold text.
            1    => [
                        'font' => [
                            'bold' => true,
                            'size' => 18,
                        ],
                    ],

            2    => ['font' => [
                        'bold' => true,
                        'size' => 14,
                    ]
                ],

            // Styling an entire column.
            // 'A1:G1'  => [
            //     'alignment' => ['horizontal' => 'left']
            // ],
            // 'F'  => [
            //     'alignment' => ['horizontal' => 'left']
            // ],
            // 'G'  => [
            //     'alignment' => ['horizontal' => 'left']
            // ],
        ];
    }
}
