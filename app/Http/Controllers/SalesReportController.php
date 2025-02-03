<?php

namespace App\Http\Controllers;

use App\Exports\SalesReportExport;
use App\Models\Billing;
use App\Models\CashFlow;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelExcel;
use Maatwebsite\Excel\Facades\Excel;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->user_type !== 'admin' && auth()->user()->user_type !== 'cashier') {
            return back()->withErrors('Unauthorized access!');
        }

        $reportsType =   'in';
        $from         =   Carbon::now()->startOfMonth()->toDateString();
        $to           =   Carbon::now()->endOfMonth()->toDateString();
        $transactionDate = Carbon::now()->toDateString();

        if (auth()->user()->user_type == 'cashier') {
            if($request->has('transaction_date')){
                $reportsType =   $request->reports_type;    
                $transactionDate     =   $request->transaction_date;    
            }
    
            $reportsData   =   CashFlow::where('type', $reportsType)
                                        ->whereDate('created_at', $transactionDate)
                                        // ->where('transacted_by', auth()->user()->id)
                                        ->where('branch_id', env('DEFAULT_BRANCH'))
                                        ->orderBy('created_at', 'asc')
                                        ->get();
        } else {
            if($request->has('reports_type') && $request->has('from') && $request->has('to')){
                $reportsType =   $request->reports_type;    
                $from   =   $request->from;    
                $to     =   $request->to;    
            }
    
            $reportsData   =   CashFlow::where('type', $reportsType)
                                        ->where('created_at', '>=', $from)
                                        ->where('created_at', '<=', $to)
                                        // ->where('transacted_by', auth()->user()->id)
                                        ->where('branch_id', env('DEFAULT_BRANCH'))
                                        ->orderBy('created_at', 'asc')
                                        ->get();
        }

        return view('sales_reports.index', compact('reportsData', 'reportsType', 'from', 'to', 'transactionDate'));
    }

    public function exportSalesReports(Request $request)
    {
        $userType = auth()->user()->user_type;
    
        $filename        = '';
        $reportsType     = 'in';
        $month          = '';
        $year           = '';
        $from           = Carbon::now()->startOfMonth()->toDateString();
        $to             = Carbon::now()->endOfMonth()->toDateString();
        $transactionDate = Carbon::now()->toDateString();

        if ($userType === 'admin' && $request->has(['reports_type', 'from', 'to'])) {
            $reportsType = $request->reports_type;
            $from        = $request->from;
            $to          = $request->to;
            $month       = Carbon::parse($from)->format('F');
            $year        = Carbon::parse($from)->format('Y');
        } elseif ($userType === 'cashier' && $request->has(['reports_type', 'transaction_date'])) {
            $reportsType    = $request->reports_type;
            $transactionDate = $request->transaction_date;
            $month         = Carbon::parse($transactionDate)->format('F');
            $year          = Carbon::parse($transactionDate)->format('Y');
        } else {
            return back()->withErrors('Invalid request parameters.');
        }

        // Determine filename based on report type
        $filenames = [
            'in' => 'INCOME_REPORTS_' . $month . '_' . $year . '.xlsx',
            'out' => 'EXPENSES_REPORTS_' . $month . '_' . $year . '.xlsx',
            'profit sharing' => 'PROFIT_SHARING_REPORTS_' . $month . '_' . $year . '.xlsx'
        ];

        $filename = $filenames[$reportsType] ?? 'SALES_REPORT_' . $month . '_' . $year . '.xlsx';

        return Excel::download(new SalesReportExport($reportsType, $from, $to, $transactionDate, auth()->user()->user_type), $filename, ExcelExcel::XLSX);
    }
}
