<?php

namespace App\Http\Controllers;

use App\Enums\TextBlastTitleType;
use Illuminate\Http\Request;
use App\Models\TextBlast;
use App\Models\TextBlastMessage;
use App\Models\User;
use App\Services\SmsService;
use App\Jobs\SendSmsJob;
use App\Models\Billing;
use App\Models\Branch;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use MyCLabs\Enum\Enum;

class TextBlastController extends Controller
{
    public function index()
    {
        $textBlasts = TextBlast::latest()->get();
        return view('text_blasts.index', compact('textBlasts'));
    }

    public function create()
    {
        // $branches = DB::table('branches')->select('name')->orderBy('name', 'asc')->pluck('name');
        $branches = Branch::orderBy('name', 'asc')->get();
        $barangays = DB::table('users')->select('barangay')->whereNotNull('barangay')->groupBy('barangay')->orderBy('barangay', 'asc')->pluck('barangay');
        // $barangays = DB::table('users')->select('barangay')->whereNotNull('barangay')->where('branch_id', env('DEFAULT_BRANCH'))->groupBy('barangay')->pluck('barangay');
        return view('text_blasts.create', compact('branches','barangays'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' =>  'required',
            'branch' =>  'required',
            'barangay' =>  'required',
        ]);

        $message = "";

        if ($request->title == TextBlastTitleType::FiberBreakAdvisory) {
            $message = "A fiber break occurs in your area. Sorry for the inconvenience it may cause. We will do our best to restore your internet as soon as possible. 
            High latency main ISP advisory: Our system detected a high latency with our main ISP, in this case some have experience intermittent or no internet connection. We are currently using our back up ISP.";

            $textBlast = new TextBlast;
            $textBlast->title = $request->title;
            $textBlast->message = $message;
            // $textBlast->branch = $request->branch; to be added soon
            $textBlast->barangay = $request->barangay;
            $textBlast->branch_id = env('DEFAULT_BRANCH');
            $textBlast->added_by = auth()->user()->id;
            $textBlast->save();

            if ($request->branch == 'all') {
                $users = User::whereHas('subscriptions', function ($query) {
                    return $query->where('status', 'active');
                })->get();
            } else {

                if ($request->barangay == 'all') {
                    $users = User::whereHas('subscriptions', function ($query) {
                        return $query->where('status', 'active');
                    })->where('branch_id', $request->branch)->get();

                } else {

                    $users = User::whereHas('subscriptions', function ($query) {
                        return $query->where('status', 'active');
                    })->where('barangay', $request->barangay)->where('branch_id', $request->branch)->get();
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

        if ($request->title == TextBlastTitleType::HighPowerLossAdvisory) {
            $message = "Our system detected a high loss of power optical in your area, in this case some have experience intermittent or no internet connection. Our field tech will conduct line checking.";
        
            $textBlast = new TextBlast;
            $textBlast->title = $request->title;
            $textBlast->message = $message;
            // $textBlast->branch = $request->branch; to be added soon
            $textBlast->barangay = $request->barangay;
            $textBlast->branch_id = env('DEFAULT_BRANCH');
            $textBlast->added_by = auth()->user()->id;
            $textBlast->save();

            if ($request->branch == 'all') {
                $users = User::whereHas('subscriptions', function ($query) {
                    return $query->where('status', 'active');
                })->get();
            } else {

                if ($request->barangay == 'all') {
                    $users = User::whereHas('subscriptions', function ($query) {
                        return $query->where('status', 'active');
                    })->where('branch_id', $request->branch)->get();
                    
                } else {

                    $users = User::whereHas('subscriptions', function ($query) {
                        return $query->where('status', 'active');
                    })->where('barangay', $request->barangay)->where('branch_id', $request->branch)->get();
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

        if ($request->title == TextBlastTitleType::ServerMaintenance) {
            $message = "We are conducting a server maintenance update. With this update you might experience intermittent or no internet connection. We are working our best to provide our valued clients a more seamless internet experience. Thank you!";
        
            $textBlast = new TextBlast;
            $textBlast->title = $request->title;
            $textBlast->message = $message;
            // $textBlast->branch = $request->branch; to be added soon
            $textBlast->barangay = $request->barangay;
            $textBlast->branch_id = env('DEFAULT_BRANCH');
            $textBlast->added_by = auth()->user()->id;
            $textBlast->save();

            if ($request->branch == 'all') {
                $users = User::whereHas('subscriptions', function ($query) {
                    return $query->where('status', 'active');
                })->get();
            } else {

                if ($request->barangay == 'all') {
                    $users = User::whereHas('subscriptions', function ($query) {
                        return $query->where('status', 'active');
                    })->where('branch_id', $request->branch)->get();
                    
                } else {

                    $users = User::whereHas('subscriptions', function ($query) {
                        return $query->where('status', 'active');
                    })->where('barangay', $request->barangay)->where('branch_id', $request->branch)->get();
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
        
        if ($request->title == TextBlastTitleType::DisconnectionNotice) {
            
            $billings = Billing::whereHas('subscription', function ($query) {
                return $query->where('status', 'active');
            })
            ->whereHas('user', function ($query) use ($request) {
                $query->when($request->barangay !== 'all', function($a) use ($request) {
                    return $a->where('barangay', $request->barangay);
                });
            })
            ->where('status', 'unpaid')
            ->whereDate('due_date', '<', Carbon::now()->subDays(7)->toDateString())
            ->when($request->branch !== 'all', function ($query) use ($request) {
                return $query->where('branch_id', $request->branch);
            })
            ->get();   
    
            foreach ($billings as $billing) {
                if ($billing->subscription) {
                    if ($billing->subscription->user) {
                        if ($billing->subscription->user->mobile_number) {
                            if (env('APP_ENV') == 'production') {
                                $mobileNumber = $billing->subscription->user->mobile_number;
                                $name = $billing->subscription->user->name;
                                $message = "Hi $name! Please be advised that your account has been temporary suspended due to unpaid balance. Please settle immediately to continue your internet service. If payment has been made ,kindly inform us. Thank you.";
                                SendSmsJob::dispatch($mobileNumber, $message);
                            }
                        }
                    }
                }
            }

            // $textBlast = new TextBlast;
            // $textBlast->title = $request->title;
            // $textBlast->message = $message;
            // // $textBlast->branch = $request->branch; to be added soon
            // $textBlast->barangay = $request->barangay;
            // $textBlast->branch_id = env('DEFAULT_BRANCH');
            // $textBlast->added_by = auth()->user()->id;
            // $textBlast->save();

            // if ($request->branch == 'all') {
            //     $users = User::whereHas('subscriptions', function ($query) {
            //         return $query->where('status', 'active');
            //     })->get();
            // } else {
            //     $users = User::whereHas('subscriptions', function ($query) {
            //         return $query->where('status', 'active');
            //     })->where('barangay', $request->barangay)->where('branch_id', $request->branch)->get();
            // }

            // foreach ($users as $user) {
            //     $sms = new TextBlastMessage;
            //     $sms->user_id = $user->id;
            //     $sms->text_blast_id = $textBlast->id;
            //     $sms->branch_id = $textBlast->branch_id;
            //     $sms->status = 'sent';
            //     $sms->save();
    
            //     SendSmsJob::dispatch($user->mobile_number, $textBlast->message);
            // }
    
            return redirect('text-blasts')->withSuccess('Message will be processed in the background.');
        }

        // $textBlast = new TextBlast;
        // $textBlast->title = $request->title;
        // $textBlast->message = $request->message;
        // $textBlast->barangay = $request->barangay;
        // $textBlast->branch_id = env('DEFAULT_BRANCH');
        // $textBlast->added_by = auth()->user()->id;
        // $textBlast->save();

        // if (env('SMS_TEST')) {
        //     $users = User::whereIn('id', [1])->get();

        //     $billing   =   Billing::whereHas('subscription', function ($query) {
        //         return $query->where('status', 'active');
        //     })
        //         ->where('status', 'unpaid')
        //         ->where('due_date', Carbon::now()->addDays(5)->toDateString())
        //         ->first();

        //     if ($billing->subscription) {
        //         if ($billing->subscription->user) {
        //             if ($billing->subscription->user->mobile_number) {

        //                 $mobileNumber = '09053042246';
        //                 $name = $billing->subscription->user->name;
        //                 $amountDue = number_format($billing->amount_due, 2);
        //                 $dueDate = Carbon::parse($billing->due_date)->format('F d, Y');
        //                 $accountNo = $billing->subscription->subscription_id;
        //                 $branchGcashName = env('BRANCH_GCASH_NAME');
        //                 $branchGcash = env('BRANCH_GCASH');
        //                 $branchAddress = env('BRANCH_ADDRESS');
        //                 $branchAssistance = env('BRANCH_ASSISTANCE');

        //                 $message = "Hi $name! A friendly reminder on your billing due date on $dueDate for Account $accountNo with the amount of $amountDue. Enjoy hassle-free payment using G-CASH: $branchGcashName - $branchGcash. You may pay also at our office in $branchAddress. If you need assistance please contact this number $branchAssistance. Thank you!";
        //                 SendSmsJob::dispatch($mobileNumber, $message);
        //             }
        //         }
        //     }
        // } else {
        //     if ($request->barangay == 'all') {
        //         $users = User::whereHas('subscriptions', function ($query) {
        //             return $query->where('status', 'active');
        //         })->where('branch_id', env('DEFAULT_BRANCH'))->get();
        //     } else {
        //         $users = User::whereHas('subscriptions', function ($query) {
        //             return $query->where('status', 'active');
        //         })->where('barangay', $request->barangay)->where('branch_id', env('DEFAULT_BRANCH'))->get();
        //     }
            
        // }


        // foreach ($users as $user) {
        //     $sms = new TextBlastMessage;
        //     $sms->user_id = $user->id;
        //     $sms->text_blast_id = $textBlast->id;
        //     $sms->branch_id = $textBlast->branch_id;
        //     $sms->status = 'sent';
        //     $sms->save();

        //     SendSmsJob::dispatch($user->mobile_number, $textBlast->message);
        // }

        // return redirect('text-blasts')->withSuccess('Message will be processed in the background.');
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
