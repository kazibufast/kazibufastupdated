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

    public function getSubscription($id = null)
    {
        if($id){
            $subscription   =   Subscription::where('subscription_id', $id)->first();
        }else{
            return response()->json([
                'message'   =>  'Subscription not found.'
            ], 400);
        }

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
}
