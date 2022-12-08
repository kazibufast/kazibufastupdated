<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TextBlast;
use App\Models\TextBlastMessage;
use App\Models\User;
use App\Services\SmsService;
use App\Jobs\SendSmsJob;
use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TextBlastController extends Controller
{
    public function index()
    {
        $textBlasts = TextBlast::latest()->get();
        return view('text_blasts.index', compact('textBlasts'));
    }

    public function create()
    {
        $barangays = DB::table('users')->select('barangay')->whereNotNull('barangay')->where('branch_id', env('DEFAULT_BRANCH'))->groupBy('barangay')->pluck('barangay');
        return view('text_blasts.create', compact('barangays'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' =>  'required',
            'message' =>  'required',
        ]);

        $textBlast = new TextBlast;
        $textBlast->title = $request->title;
        $textBlast->message = $request->message;
        $textBlast->barangay = $request->barangay;
        $textBlast->branch_id = env('DEFAULT_BRANCH');
        $textBlast->added_by = auth()->user()->id;
        $textBlast->save();

        if (env('SMS_TEST')) {
            $users = User::whereIn('id', [1])->get();

            $billing   =   Billing::whereHas('subscription', function ($query) {
                return $query->where('status', 'active');
            })
                ->where('status', 'unpaid')
                ->where('due_date', Carbon::now()->addDays(5)->toDateString())
                ->first();

            if ($billing->subscription) {
                if ($billing->subscription->user) {
                    if ($billing->subscription->user->mobile_number) {

                        $mobileNumber = '09053042246';
                        $name = $billing->subscription->user->name;
                        $amountDue = number_format($billing->amount_due, 2);
                        $dueDate = Carbon::parse($billing->due_date)->format('F d, Y');
                        $accountNo = $billing->subscription->subscription_id;
                        $branchGcashName = env('BRANCH_GCASH_NAME');
                        $branchGcash = env('BRANCH_GCASH');
                        $branchAddress = env('BRANCH_ADDRESS');
                        $branchAssistance = env('BRANCH_ASSISTANCE');

                        $message = "Hi $name! A friendly reminder on your billing due date on $dueDate for Account $accountNo with the amount of $amountDue. Enjoy hassle-free payment using G-CASH: $branchGcashName - $branchGcash. You may pay also at our office in $branchAddress. If you need assistance please contact this number $branchAssistance. Thank you!";
                        SendSmsJob::dispatch($mobileNumber, $message);
                    }
                }
            }
        } else {
            if ($request->barangay == 'all') {
                $users = User::whereHas('subscriptions', function ($query) {
                    return $query->where('status', 'active');
                })->where('branch_id', env('DEFAULT_BRANCH'))->get();
            } else {
                $users = User::whereHas('subscriptions', function ($query) {
                    return $query->where('status', 'active');
                })->where('barangay', $request->barangay)->where('branch_id', env('DEFAULT_BRANCH'))->get();
            }
            
        }


        foreach ($users as $user) {
            $sms = new TextBlastMessage;
            $sms->user_id = $user->id;
            $sms->text_blast_id = $textBlast->id;
            $sms->branch_id = $textBlast->branch_id;
            $sms->status = 'sent';
            $sms->save();

            SendSmsJob::dispatch($user->mobile_number, $textBlast->message);
        }

        return redirect('text-blasts')->withSuccess('Message will be processed in the background.');
    }

    public function destroy($id)
    {
        $sms   =   TextBlast::find($id);
        $sms->delete();

        return response()->json(['message' => 'deleted sms']);
    }

    public function resend($id)
    {
        $textBlast   =   TextBlast::find($id);

        if (env('SMS_TEST')) {
            $users = User::whereIn('id', [1])->get();

            $billing   =   Billing::whereHas('subscription', function ($query) {
                return $query->where('status', 'active');
            })
                ->where('status', 'unpaid')
                ->where('due_date', Carbon::now()->addDays(5)->toDateString())
                ->first();

            if ($billing->subscription) {
                if ($billing->subscription->user) {
                    if ($billing->subscription->user->mobile_number) {

                        $mobileNumber = '09053042246';
                        $name = $billing->subscription->user->name;
                        $amountDue = number_format($billing->amount_due, 2);
                        $dueDate = Carbon::parse($billing->due_date)->format('F d, Y');
                        $accountNo = $billing->subscription->subscription_id;
                        $branchGcashName = env('BRANCH_GCASH_NAME');
                        $branchGcash = env('BRANCH_GCASH');
                        $branchAddress = env('BRANCH_ADDRESS');
                        $branchAssistance = env('BRANCH_ASSISTANCE');

                        $message = "Hi $name! A friendly reminder on your billing due date on $dueDate for Account $accountNo with the amount of $amountDue. Enjoy hassle-free payment using G-CASH: $branchGcashName - $branchGcash. You may pay also at our office in $branchAddress. If you need assistance please contact this number $branchAssistance. Thank you!";
                        SendSmsJob::dispatch($mobileNumber, $message);
                    }
                }
            }
        } else {
            $users = User::whereHas('subscriptions', function ($query) {
                return $query->where('status', 'active');
            })->where('branch_id', env('DEFAULT_BRANCH'))->get();
            if ($textBlast->barangay == 'all') {
                $users = User::whereHas('subscriptions', function ($query) {
                    return $query->where('status', 'active');
                })->where('branch_id', env('DEFAULT_BRANCH'))->get();
            } else {
                $users = User::whereHas('subscriptions', function ($query) {
                    return $query->where('status', 'active');
                })->where('barangay', $textBlast->barangay)->where('branch_id', env('DEFAULT_BRANCH'))->get();
            }
        }
        info($users);
        foreach ($users as $user) {
            $sms = new TextBlastMessage;
            $sms->user_id = $user->id;
            $sms->text_blast_id = $textBlast->id;
            $sms->branch_id = $textBlast->branch_id;
            $sms->status = 'sent';
            $sms->save();

            SendSmsJob::dispatch($user->mobile_number, $textBlast->message);
        }


        return response()->json(['message' => 'deleted sms']);
    }
}
