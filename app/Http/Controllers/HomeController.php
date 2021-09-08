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
        $clients        =   User::where('user_type', 'client')->count();
        $subscriptions  =   Subscription::where('status', 'active')->whereHas('user')->count();
        $cash_in        =   CashFlow::where('type', 'in')->sum('debit_amount');
        $cash_out       =   CashFlow::where('type', 'out')->sum('credit_amount');

        return view('dashboard', compact('clients', 'subscriptions', 'cash_in', 'cash_out'));
    }
}
