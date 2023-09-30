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
        if (auth()->user()->user_type !== 'admin') {
            return back()->withErrors('Unauthorized access!');
        }

        $reportsType =   'in';
        $from         =   Carbon::now()->startOfMonth()->toDateString();
        $to           =   Carbon::now()->endOfMonth()->toDateString();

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

        return view('sales_reports.index', compact('reportsData', 'reportsType', 'from', 'to'));
    }

    public function exportSalesReports(Request $request)
    {
        if (auth()->user()->user_type !== 'admin') {
            return back()->withErrors('Unauthorized access!');
        }

        $filename     = '';
        $reportsType  =   'in';
        $month        = '';
        $year         = '';
        $from         =   Carbon::now()->startOfMonth()->toDateString();
        $to           =   Carbon::now()->endOfMonth()->toDateString();

        if($request->has('reports_type') && $request->has('from') && $request->has('to')){
            $reportsType =   $request->reports_type;    
            $from   =   $request->from;    
            $to     =   $request->to;    
            $month  =   Carbon::parse($from)->format('F');
            $year  =   Carbon::parse($from)->format('Y');
        }

        if ($reportsType == 'in') {
            $filename = 'INCOME_REPORTS_'.$month.'_'.$year.'.xlsx';
        }

        if ($reportsType == 'out') {
            $filename = 'EXPENSES_REPORTS_'.$month.'_'.$year.'.xlsx';
        }

        if ($reportsType == 'profit sharing') {
            $filename = 'PROFIT_SHARING_REPORTS_'.$month.'_'.$year.'.xlsx';
        }

        return Excel::download(new SalesReportExport($reportsType, $from, $to), $filename,ExcelExcel::XLSX);
    }
}
