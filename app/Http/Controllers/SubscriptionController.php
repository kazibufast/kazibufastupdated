<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DataHistory;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\Billing;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $status         =   'all';

        if($request->has('status')){
            $status =   $request->status;
        }

        if($status == 'all'){
            $subscriptions  =   Subscription::all();
        }else{
            $subscriptions  =   Subscription::where('status', $status)->get();
        }

        return view('subscriptions.index', compact('subscriptions', 'status'));
    }

    public function create()
    {
        $users              =   User::where('user_type', 'client')->get();
        $plans              =   Plan::all();
        $subscription_id    =   Carbon::now()->format('Y').rand(000000, 999999);
        $all_users          =   User::all();

        return view('subscriptions.create', compact('users', 'plans', 'subscription_id', 'all_users'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'client'            =>  'required',
            'plan'              =>  'required',
            'transaction_date'  =>  'required',
        ]);

        $subscription                   =   new Subscription;
        $subscription->user_id          =   $request->client;
        $subscription->plan_id          =   $request->plan;
        $subscription->transaction_date =   $request->transaction_date;
        $subscription->status           =   'pending';
        $subscription->added_by         =   \Auth::user()->id;
        $subscription->referred_by      =   $request->referral;
        $subscription->subscription_id  =   $request->subscription_id;
        $subscription->save();

        // $billing                    =   new Billing;
        // $billing->user_id           =   $request->client;
        // $billing->plan_id           =   $request->plan;
        // $billing->subscription_id   =   $subscription->id;
        // $billing->amount_due        =   Plan::find($request->plan)->price;
        // $billing->due_date          =   $request->next_due_date;
        // $billing->balance           =   Plan::find($request->plan)->price;
        // $billing->status            =   'unpaid';
        // $billing->reference_number  =   $request->subscription_id;
        // $billing->save();

        $data               =   new DataHistory;
        $data->type         =   'subscription';
        $data->description  =   'Added new subscription';
        $data->new_data     =   json_encode($subscription);
        $data->user_id      =   \Auth::user()->id;
        $data->save();

        return redirect('subscriptions/view/'.$subscription->id)->withSuccess('New subscription addded successfully.');
    }

    public function view($id)
    {
        $subscription   =   Subscription::find($id);

        return view('subscriptions.view', compact('subscription'));
    }

    public function destroy($id)
    {
        $subscription   =   Subscription::find($id);
        $subscriptiond  =   $subscription;
        $subscription->delete();

        Billing::where('subscription_id', $subscription->id)->delete();

        $data               =   new DataHistory;
        $data->type         =   'subscription';
        $data->description  =   'Deleted subscription ' . $subscriptiond->subscription_id;
        $data->prev_data    =   json_encode($subscriptiond);
        $data->user_id      =   \Auth::user()->id;
        $data->save();

        return response()->json(['message' => 'deleted subscription']);
    }

    public function edit($id)
    {
        $users              =   User::where('user_type', 'client')->get();
        $plans              =   Plan::all();
        $subscription       =   Subscription::find($id);
        $all_users          =   User::all();

        return view('subscriptions.edit', compact('users', 'plans', 'all_users', 'subscription'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'client'            =>  'required',
            'plan'              =>  'required',
            'transaction_date'  =>  'required',
        ]);

        $subscription                   =   Subscription::find($id);
        $subscription1                  =   $subscription;
        $subscription->user_id          =   $request->client;
        $subscription->plan_id          =   $request->plan;
        $subscription->transaction_date =   $request->transaction_date;
        $subscription->referred_by      =   $request->referral;
        $subscription->save();

        $data               =   new DataHistory;
        $data->type         =   'subscription';
        $data->description  =   'Updated subscription';
        $data->new_data     =   json_encode($subscription);
        $data->prev_data    =   json_encode($subscription1);
        $data->user_id      =   \Auth::user()->id;
        $data->save();

        return redirect('subscriptions/view/'.$subscription->id)->withSuccess('Subscription updated successfully.');
    }
    
}
