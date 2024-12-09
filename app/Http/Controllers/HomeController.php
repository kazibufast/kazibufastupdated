<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subscription;
use App\Models\CashFlow;
use App\Models\Billing;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        if(\Auth::user()->user_type == 'admin'){
            $clients                    =   User::where('user_type', 'client')->where('branch_id', env('DEFAULT_BRANCH'))->count();
            $subscriptions              =   Subscription::where('status', 'active')->whereHas('user')->where('branch_id', env('DEFAULT_BRANCH'))->count();
            $cash_in                    =   CashFlow::where('type', 'in')->where('branch_id', env('DEFAULT_BRANCH'))->sum('debit_amount');
            $cash_out                   =   CashFlow::where('type', 'out')->where('branch_id', env('DEFAULT_BRANCH'))->sum('credit_amount');
            $total_collectible          =   Billing::whereHas('subscription')->where('branch_id', env('DEFAULT_BRANCH'))->sum('original_amount');
            $total_collection           =   Billing::whereHas('subscription')->where('branch_id', env('DEFAULT_BRANCH'))->sum('amount_paid');
            $total_monthly_collectible  =   Billing::whereHas('subscription')->where('branch_id', env('DEFAULT_BRANCH'))->where('due_date', '>=', Carbon::now()->startOfMonth()->toDateString())->where('due_date', '<=', Carbon::now()->endOfMonth()->toDateString())->sum('original_amount');
            $total_monthly_collection   =   Billing::whereHas('subscription')->where('branch_id', env('DEFAULT_BRANCH'))->where('payment_date', '>=', Carbon::now()->startOfMonth()->toDateString())->where('payment_date', '<=', Carbon::now()->endOfMonth()->toDateString())->sum('amount_paid');
        }else{
            $clients                    =   User::where('user_type', 'client')->where('referred_by', \Auth::user()->id)->where('branch_id', env('DEFAULT_BRANCH'))->count();
            $subscriptions              =   Subscription::where('status', 'active')->whereHas('user')->where('referred_by', \Auth::user()->id)->where('branch_id', env('DEFAULT_BRANCH'))->count();
            $cash_in                    =   0;
            $cash_out                   =   0;
            $total_collectible          =   0;
            $total_collection           =   0;
            $total_monthly_collectible  =   0;
            $total_monthly_collection   =   0;
        }
        

        return view('dashboard', compact('clients', 'subscriptions', 'cash_in', 'cash_out', 'total_collectible', 'total_collection', 'total_monthly_collectible', 'total_monthly_collection'));
    }

    public function landingPage() 
    {
        return view('index');
    }
}
