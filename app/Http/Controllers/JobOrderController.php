<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOrder;

class JobOrderController extends Controller
{
    public function index(Request $request)
    {
        $status         =   'all';

        if($request->has('status')){
            $status =   $request->status;
        }

        if($status == 'all'){
            $job_orders  =   JobOrder::all();
        }else{
            $job_orders  =   JobOrder::where('status', $status)->get();
        }

        return view('job_orders.index', compact('job_orders', 'status'));
    }
}
