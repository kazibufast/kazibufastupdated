<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subscription;
use App\Models\CashFlow;

class HomeController extends Controller
{
    public function index()
    {
        if(\Auth::user()->user_type == 'admin'){
            $clients        =   User::where('user_type', 'client')->count();
            $subscriptions  =   Subscription::where('status', 'active')->whereHas('user')->count();
            $cash_in        =   CashFlow::where('type', 'in')->sum('debit_amount');
            $cash_out       =   CashFlow::where('type', 'out')->sum('credit_amount');
        }else{
            $clients        =   User::where('user_type', 'client')->where('referred_by', \Auth::user()->id)->count();
            $subscriptions  =   Subscription::where('status', 'active')->whereHas('user')->where('referred_by', \Auth::user()->id)->count();
            $cash_in        =   0;
            $cash_out       =   0;
        }
        

        return view('dashboard', compact('clients', 'subscriptions', 'cash_in', 'cash_out'));
    }
}
