<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Billing;
use App\Models\CashFlow;
use App\Models\User;
use App\Models\DataHistory;
use App\Models\Plan;
use App\Models\Announcement;
use Carbon\Carbon;
use App\Http\Resources\AnnouncementResource;
use App\Http\Resources\BillingResource;
use App\Http\Resources\PlanResource;
use App\Http\Resources\SubscriptionResource;
use App\Http\Resources\UserResource;

class AppController extends Controller
{
    public function getAnnouncement()
    {
        $announcement   =   Announcement::where('status', 'active')->get();
        return response()->json([
            'announcements'  =>  $announcement ? AnnouncementResource::collection($announcement) : null
        ], 200);
    }

    public function getSubscription(Request $request)
    {
        $subscription   =   Subscription::where('subscription_id', $request->account_number)->first();

        if($subscription){
            return response()->json([
                'subscription'  =>  new SubscriptionResource($subscription),
                'message'       =>  'Subscription found.'
            ], 200);
        }

        return response()->json([
            'message'   =>  'Subscription not found.'
        ], 400);
    }

    public function getSubscriptionDetails($id)
    {
        $subscription   =   Subscription::find($id);
        $billing        =   null;
        $billings       =   null;

        if($subscription){
            $billing    =   Billing::where('subscription_id', $subscription->id)->where('status', 'unpaid')->first();
            $billings   =   Billing::where('subscription_id', $subscription->id)->where('status', '!=', 'unpaid')->get();
        }

        if($subscription){
            return response()->json([
                'subscription'      =>  new SubscriptionResource($subscription),
                'current_billing'   =>  $billing ? new BillingResource($billing) : null,
                'billings'          =>  $billings ? BillingResource::collection($billings) : null,
                'message'           =>  'Subscription found.'
            ], 200);
        }

        return response()->json([
            'message'   =>  'Subscription not found.'
        ], 400);
    }
}
