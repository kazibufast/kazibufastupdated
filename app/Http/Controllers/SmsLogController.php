<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\SmsLog;
use App\Models\Branch;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Jobs\RecordSmsJob;
use App\Exports\SmsReportExport;
use Maatwebsite\Excel\Excel as ExcelExcel;
use Maatwebsite\Excel\Exceptions\LaravelExcelException;
use Maatwebsite\Excel\Facades\Excel;

class SmsLogController extends Controller
{

    function moWebhook(Request $request){

        Log::info("mo: $request");
    }

     function drlWebhook(Request $request){

        RecordSmsJob::dispatch(
            $request->transid,
            $request->status_code,
        );
        
    }

    public function index(Request $request)
    {
        $from = $request->from ? Carbon::parse($request->from)->toDateString() : Carbon::now()->startOfMonth()->toDateString();
        $to = $request->to ? Carbon::parse($request->to)->toDateString() : Carbon::now()->endOfMonth()->toDateString();

        $status = $request->status;

        if ($status && $status != 'all') {
            $smsQuery = SmsLog::with('client', 'subscription')
                ->where('branch_id', env('DEFAULT_BRANCH'))
                ->where('status', $status);
        } else {
            $smsQuery = SmsLog::with('client', 'subscription')
                ->where('branch_id', env('DEFAULT_BRANCH'));
        }

        // ❗ Execute the query and store the result
        $sms = $smsQuery->whereBetween('date', [$from, $to])
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Sum credit count from the retrieved data
        $totalCredit = $sms->sum('credit_count');

        // Add fallback message if message is null
        foreach ($sms as $smss) {
            $smss->message = $smss->message ?? "We're sorry, but it appears that no message content was recorded when this SMS was generated. This may have occurred due to a technical issue or an unexpected error in our system. If you were expecting to receive a specific message, we recommend reaching out to our support team for further assistance. We apologize for any inconvenience and appreciate your understanding.";
        }

        return view('sms.index', compact('sms', 'totalCredit', 'status', 'from', 'to'));
    }

    public function mobile(Request $request){
        $status         =   1;
        $branches       =   Branch::orderBy('id')->get();

        if($request->has('status')){
            $status =   $request->status;
        }

        $subscriptions = Subscription::where('status', 'active')
                        ->whereHas('user', function ($query) {
                            $query->where('user_type', 'client')
                                ->where(function ($q) {
                                    $q->where('mobile_number', 'like', '9%')
                                        ->orWhereRaw('CHAR_LENGTH(mobile_number) <= 10');
                                });
                        })
                        ->orderBy('id', 'desc')
                        ->get();
        return view('sms.mobile', compact('subscriptions', 'status', 'branches'));
    }

    public function exportSmsReports(Request $request) {
    
        $dateStart = Carbon::parse($request->date_start)->format('M. d');
        $dateEnd   = Carbon::parse($request->date_end)->format('M. d');
        $fileName = "SMS_REPORT_{$dateStart}-{$dateEnd}.xlsx";

        return Excel::download(new SmsReportExport($request->date_start, $request->date_end), $fileName, ExcelExcel::XLSX);
    }

}
