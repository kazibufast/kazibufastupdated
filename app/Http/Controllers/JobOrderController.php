<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOrder;
use App\Models\Subscription;
use App\Models\DataHistory;

class JobOrderController extends Controller
{
    public function index(Request $request)
    {
        $status         =   'all';

        if($request->has('status')){
            $status =   $request->status;
        }

        if($status == 'all'){
            $job_orders  =   JobOrder::whereHas('subscription')->whereHas('client')->where('branch_id', env('DEFAULT_BRANCH'))->get();
        }else{
            $job_orders  =   JobOrder::where('status', $status)->whereHas('client')->whereHas('subscription')->where('branch_id', env('DEFAULT_BRANCH'))->get();
        }

        return view('job_orders.index', compact('job_orders', 'status'));
    }

    public function chooseSubscription()
    {
        $subscriptions  =   Subscription::where('status', 'pending')->whereDoesntHave('job_order')->where('branch_id', env('DEFAULT_BRANCH'))->get();

        return view('job_orders.choose_subscription', compact('subscriptions'));
    }

    public function create($id)
    {
        $subscription   =   Subscription::find($id);

        return view('job_orders.create', compact('subscription'));
    }

    public function store(Request $request, $id)
    {
        $this->validate($request, [
            'transaction_date'  =>  'required',
            'type'              =>  'required'
        ]);

        if(!JobOrder::where('subscription_id', $id)->where('branch_id', env('DEFAULT_BRANCH'))->first()){
            $subscription                   =   Subscription::find($id);
            $job_order                      =   new JobOrder;
            $job_order->subscription_id     =   $subscription->id;
            $job_order->client_id           =   $subscription->user_id;
            $job_order->type                =   $request->type;
    
            if($request->type == 'wired'){
                $job_order->lcp_no          =   $request->lcp_no;
                $job_order->nap_no          =   $request->nap_no;
                $job_order->port_no         =   $request->port_no;
                $job_order->span_no         =   $request->span_no;
                $job_order->olt_queue       =   $request->olt_queue;
                $job_order->ip_address      =   $request->ip_address;
                $job_order->mac_address     =   $request->mac_address;
            }else{
                $job_order->device_use      =   $request->device_use;
                $job_order->ip_address      =   $request->ip_address_wireless;
                $job_order->mac_address     =   $request->mac_address_wireless;
                $job_order->pppoe_name      =   $request->pppoe_name;
            }
           
            $job_order->remarks             =   $request->remarks;
            $job_order->transaction_date    =   $request->transaction_date;
            $job_order->branch_id           =   env('DEFAULT_BRANCH');
            $job_order->save();
    
            $data               =   new DataHistory;
            $data->type         =   'job_order';
            $data->description  =   'Added new job order';
            $data->new_data     =   json_encode($job_order);
            $data->user_id      =   \Auth::user()->id;
            $data->branch_id    =   env('DEFAULT_BRANCH');
            $data->save();
        }

        return redirect('job-orders/view/'.$job_order->id)->withSuccess('Job Order created successfully.');
    }

    public function view($id)
    {
        $job_order      =   JobOrder::find($id);
        $subscription   =   Subscription::find($job_order->subscription_id);

        return view('job_orders.view', compact('job_order', 'subscription'));
    }

    public function edit($id)
    {
        $job_order      =   JobOrder::find($id);
        $subscription   =   Subscription::find($job_order->subscription_id);

        return view('job_orders.edit', compact('job_order', 'subscription'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'transaction_date'    =>  'required'
        ]);

        $job_order                      =   JobOrder::find($id);
        $job_order1                     =   $job_order;
        $job_order->type                =   $request->type;

        if($request->type == 'wired'){
            $job_order->lcp_no          =   $request->lcp_no;
            $job_order->nap_no          =   $request->nap_no;
            $job_order->port_no         =   $request->port_no;
            $job_order->span_no         =   $request->span_no;
            $job_order->olt_queue       =   $request->olt_queue;
            $job_order->ip_address      =   $request->ip_address;
            $job_order->mac_address     =   $request->mac_address;
        }else{
            $job_order->device_use      =   $request->device_use;
            $job_order->ip_address      =   $request->ip_address_wireless;
            $job_order->mac_address     =   $request->mac_address_wireless;
            $job_order->pppoe_name      =   $request->pppoe_name;
        }
        
        $job_order->remarks             =   $request->remarks;
        $job_order->transaction_date    =   $request->transaction_date;
        $job_order->branch_id           =   env('DEFAULT_BRANCH');
        $job_order->save();

        $data               =   new DataHistory;
        $data->type         =   'job_order';
        $data->description  =   'Updated job order';
        $data->new_data     =   json_encode($job_order);
        $data->prev_data    =   json_encode($job_order1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('job-orders/view/'.$job_order->id)->withSuccess('Job Order updated successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $this->validate($request, [
            'status'    =>  'required'
        ]);
        $job_order                      =   JobOrder::find($id);
        $job_order1                     =   $job_order;
        $subscription                   =   Subscription::find($job_order->subscription_id);
        $subscription1                  =   $subscription;

        if($request->status == 'for-installation'){
            $job_order->status                  =   $request->status;
            $job_order->for_installation_date   =   $request->for_installation_date;

            $subscription->status               =   $request->status;
        } 

        if($request->status == 'installed'){
            $job_order->status              =   $request->status;
            $job_order->installed_date      =   $request->installed_date;
            $job_order->installed_by        =   $request->installed_by;

            $subscription->status           =   'for-activation';
            $subscription->installed_date   =   $request->installed_date;
        } 

        if ($request->status == 'cancelled') {
            $job_order->status         = $request->status;
        }

        if($request->status == 'ended'){
            $job_order->status          =   $request->status;
            $job_order->end_date        =   $request->end_date;

            $subscription->status       =   $request->status;
            $subscription->end_date     =   $request->end_date;
        } 

        $job_order->save();
        $subscription->save();

        $data               =   new DataHistory;
        $data->type         =   'job_order';
        $data->description  =   'Updated job order status';
        $data->new_data     =   json_encode($job_order);
        $data->prev_data    =   json_encode($job_order1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        $data               =   new DataHistory;
        $data->type         =   'subscription';
        $data->description  =   'Updateds subscription status';
        $data->new_data     =   json_encode($subscription);
        $data->prev_data    =   json_encode($subscription1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('job-orders/view/'.$job_order->id)->withSuccess('Job Order status updated successfully.');
    }

    public function destroy($id)
    {
        $job_order   =   JobOrder::find($id);
        $job_orderd  =   $job_order;
        $job_order->delete();


        $data               =   new DataHistory;
        $data->type         =   'job_order';
        $data->description  =   'Deleted job_order ' . $job_orderd->id;
        $data->prev_data    =   json_encode($job_orderd);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return response()->json(['message' => 'deleted job order']);
    }

    public function multiplePrint(Request $request)
    {
        $job_orders =   JobOrder::whereIn('id', $request->ids)->where('branch_id', env('DEFAULT_BRANCH'))->get();

        return view('job_orders.multiple_print', compact('job_orders'));
    }
}
