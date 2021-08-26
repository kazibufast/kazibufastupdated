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
    public function index()
    {
        $subscriptions  =   Subscription::all();

        return view('subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $users              =   User::where('user_type', 'client')->get();
        $plans              =   Plan::all();
        $subscription_id    =   strtoupper(Str::random(5).Carbon::now()->format('Ymd').Subscription::count());

        return view('subscriptions.create', compact('users', 'plans', 'subscription_id'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'client'        =>  'required',
            'plan'          =>  'required',
            'start_date'    =>  'required',
            'next_due_date' =>  'required'
        ]);

        $subscription                   =   new Subscription;
        $subscription->user_id          =   $request->client;
        $subscription->plan_id          =   $request->plan;
        $subscription->start_date       =   $request->start_date;
        $subscription->status           =   'active';
        $subscription->added_by         =   \Auth::user()->id;
        $subscription->subscription_id  =   $request->subscription_id;
        $subscription->save();

        $billing                    =   new Billing;
        $billing->user_id           =   $request->client;
        $billing->plan_id           =   $request->plan;
        $billing->subscription_id   =   $subscription->id;
        $billing->amount_due        =   Plan::find($request->plan)->price;
        $billing->due_date          =   $request->next_due_date;
        $billing->balance           =   Plan::find($request->plan)->price;
        $billing->status            =   'unpaid';
        $billing->reference_number  =   $request->subscription_id;
        $billing->save();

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
}
