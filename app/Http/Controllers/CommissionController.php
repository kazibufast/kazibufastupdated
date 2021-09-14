<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commission;
use App\Models\DataHistory;
use App\Models\User;
use App\Models\Subscription;
use App\Models\CashFlow;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        $status = 'all';
        
        if($request->has('status')){
            $status =   $request->status;
        }

        if($status == 'all'){
            $commissions    =   Commission::where('branch_id', env('DEFAULT_BRANCH'))->get();
        }else{
            $commissions    =   Commission::where('status', $status)->where('branch_id', env('DEFAULT_BRANCH'))->get();
        }

        return view('commissions.index', compact('commissions', 'status'));
    }

    public function create()
    {
        $all_users      =   User::where('user_type', 'sales')->get();
        $subscriptions  =   Subscription::where('status', 'active')->where('branch_id', env('DEFAULT_BRANCH'))->get();

        return view('commissions.create', compact('all_users', 'subscriptions'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'agent'         =>  'required',
            'subscription'  =>  'required',
            'amount'        =>  'required',
            'type'          =>  'required',
            'status'        =>  'required'
        ]);

        $check  =   Commission::where('user_id', $request->agent)->where('branch_id', env('DEFAULT_BRANCH'))->where('subscription_id', $request->subscription)->first();

        if($check){
            return redirect('commissions/create')->withError('Oops! This subscription already have commission entry.');
        } 

        $commission                     =   new Commission;
        $commission->user_id            =   $request->agent;
        $commission->subscription_id    =   $request->subscription;
        $commission->status             =   $request->status;
        $commission->type               =   $request->type;
        $commission->added_by           =   \Auth::user()->id;
        $commission->amount             =   $request->amount;
        $commission->branch_id          =   env('DEFAULT_BRANCH');

        if($commission->status == 'paid'){
            $commission->payment_date   =   $request->payment_date;
        }

        $commission->save();

        if($commission->status == 'paid'){
            $cashflow                   =   new CashFlow;
            $cashflow->transacted_by    =   \Auth::user()->id;
            $cashflow->details          =   'Payment to ' . $commission->user->name . ' for subscription #'. $commission->subscription->subscription_id . ' commission.';
            $cashflow->type             =   'out';
            $cashflow->reference_number =   strtoupper(Str::random(10));
            $cashflow->date             =   $commission->payment_date;
            $cashflow->credit_amount    =   $commission->amount;
            $cashflow->commission_id    =   $commission->id;
            $cashflow->subscription_id  =   $commission->subscription_id;
            $cashflow->user_id          =   $commission->user_id;
            $cashflow->branch_id        =   env('DEFAULT_BRANCH');
            $cashflow->save();
        }

        $data               =   new DataHistory;
        $data->type         =   'commission';
        $data->description  =   'Added new commission';
        $data->new_data     =   json_encode($commission);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('commissions')->withSuccess('New commission added successfully.');
    }

    public function edit($id)
    {
        $all_users      =   User::where('user_type', 'sales')->get();
        $subscriptions  =   Subscription::where('status', 'active')->where('branch_id', env('DEFAULT_BRANCH'))->get();
        $commission     =   Commission::find($id);

        return view('commissions.edit', compact('all_users', 'subscriptions', 'commission'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'agent'         =>  'required',
            'subscription'  =>  'required',
            'amount'        =>  'required',
            'type'          =>  'required',
            'status'        =>  'required'
        ]);

        $commission                     =   Commission::find($id);
        $commission1                    =   $commission;
        $commission->user_id            =   $request->agent;
        $commission->subscription_id    =   $request->subscription;
        $commission->status             =   $request->status;
        $commission->type               =   $request->type;
        $commission->added_by           =   \Auth::user()->id;
        $commission->amount             =   $request->amount;
        $commission->branch_id          =   env('DEFAULT_BRANCH');

        if($commission->status == 'paid'){
            $commission->payment_date   =   $request->payment_date;
        }

        $commission->save();

        if($commission->status == 'paid'){
            if(CashFlow::where('commission_id', $commission->id)->first()){
                $cashflow                   =   CashFlow::where('commission_id', $commission->id)->first();
                $cashflow->transacted_by    =   \Auth::user()->id;
                $cashflow->details          =   'Payment to ' . $commission->user->name . ' for subscription #'. $commission->subscription->subscription_id . ' commission.';
                $cashflow->type             =   'out';
                $cashflow->date             =   $commission->payment_date;
                $cashflow->credit_amount    =   $commission->amount;
                $cashflow->commission_id    =   $commission->id;
                $cashflow->subscription_id  =   $commission->subscription_id;
                $cashflow->user_id          =   $commission->user_id;
                $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                $cashflow->save();
            }else{
                $cashflow                   =   new CashFlow;
                $cashflow->transacted_by    =   \Auth::user()->id;
                $cashflow->details          =   'Payment to ' . $commission->user->name . ' for subscription #'. $commission->subscription->subscription_id . ' commission.';
                $cashflow->type             =   'out';
                $cashflow->reference_number =   strtoupper(Str::random(10));
                $cashflow->date             =   $commission->payment_date;
                $cashflow->credit_amount    =   $commission->amount;
                $cashflow->commission_id    =   $commission->id;
                $cashflow->subscription_id  =   $commission->subscription_id;
                $cashflow->user_id          =   $commission->user_id;
                $cashflow->branch_id        =   env('DEFAULT_BRANCH');
                $cashflow->save();
            }
        }else{
            if(CashFlow::where('commission_id', $commission->id)->first()){
                CashFlow::where('commission_id', $commission->id)->delete();
            }

            $commission->payment_date   =   null;
        }

        $data               =   new DataHistory;
        $data->type         =   'commission';
        $data->description  =   'Updated commission';
        $data->new_data     =   json_encode($commission);
        $data->prev_data    =   json_encode($commission1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('commissions')->withSuccess('Commission updated successfully.');
    }

    public function destroy($id)
    {
        $commission   =   Commission::find($id);
        $commission1  =   $commission;
        $commission->delete();

        if(CashFlow::where('commission_id', $commission1->id)->first()){
            CashFlow::where('commission_id', $commission1->id)->delete();
        }

        $data               =   new DataHistory;
        $data->type         =   'commission';
        $data->description  =   'Deleted commission';
        $data->prev_data    =   json_encode($commission1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return response()->json(['message' => 'deleted commission']);
    }
}
