<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DataHistory;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Mail\SendUserCredentialMail;
use App\Mail\SendPasswordResetMail;
use App\Models\Branch;
use Illuminate\Support\Facades\Mail;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $status     =   'all';

        if($request->has('status')){
            $status =   $request->status;
        }

        if($status == 'all'){
            if(\Auth::user()->user_type == 'admin'){
                $clients    =   User::where('user_type', 'client')->where('branch_id', env('DEFAULT_BRANCH'))->get();
            }else{
                $clients    =   User::where('user_type', 'client')->where('referred_by', \Auth::user()->id)->where('branch_id', env('DEFAULT_BRANCH'))->get();
            }
        }else{
            if(\Auth::user()->user_type == 'admin'){
                $clients    =   User::where('user_type', 'client')->where('status', $status)->where('branch_id', env('DEFAULT_BRANCH'))->get();
            }else{
                $clients    =   User::where('user_type', 'client')->where('referred_by', \Auth::user()->id)->where('status', $status)->where('branch_id', env('DEFAULT_BRANCH'))->get();
            }
        }

        return view('clients.index', compact('clients', 'status'));
    }

    public function create()
    {
        $all_users  =   User::where('user_type', 'sales')->get();
        $branchTown = Branch::where('id', env('DEFAULT_BRANCH'))->first();

        return view('clients.create', compact(['all_users', 'branchTown']));
    }

    public function edit($id)
    {
        $user       =   User::find($id);
        $all_users  =   User::where('user_type', 'sales')->get();

        return view('clients.edit', compact('user', 'all_users'));
    }

    public function view($id)
    {
        $user   =   User::find($id);

        return view('clients.view', compact('user'));
    }

    public function destroy($id)
    {
        $user   =   User::find($id);
        $client =   $user;
        $user->delete();

        $data               =   new DataHistory;
        $data->type         =   'client';
        $data->description  =   'Deleted client ' . $client->name;
        $data->prev_data    =   json_encode($client);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return response()->json(['message' => 'deleted client']);
    }

    public function store(Request $request)
    {
        $this->validate($request,[
            'name'              =>  'required',
            'email'             =>  'nullable|email|unique:users',
            'street'            =>  'required',
            'barangay'          =>  'required',
            'mobile_number'     =>  'required|unique:users',
            'registration_date' =>  'required'
        ]);

        $password_random                =   Str::random(10);

        $client                         =   new User;
        $client->username               =   'kazibu'.Carbon::now()->format('ymdhis');
        $client->name                   =   $request->name;
        $client->email                  =   $request->email;
        $client->mobile_number          =   $request->mobile_number;
        $client->street                 =   $request->street;
        $client->barangay               =   $request->barangay;
        $client->town                   =   $request->town;
        $client->province               =   $request->province;
        $client->registration_date      =   $request->registration_date;
        $client->user_type              =   'client';
        $client->added_by               =   \Auth::user()->id;
        $client->referred_by            =   $request->referral;
        $client->password               =   \Hash::make($password_random);
        $client->branch_id              =   env('DEFAULT_BRANCH');
        $client->status                 = 'inactive';
        // if(\Auth::user()->user_type !== 'admin'){
        //     $client->status                 =   'in-active';  
        // }else{
        //     $client->status                 =   'active';
        // }
        $client->save();
        
        $data               =   new DataHistory;
        $data->type         =   'client';
        $data->description  =   'Added new ' . $client->user_type;
        $data->new_data     =   json_encode($client);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        if(env('APP_ENV') == 'production'){
            if($client->email){
                Mail::to($client->email)->queue(new SendUserCredentialMail($client->name, $client->username, $password_random));
            }
        }

        return redirect('clients')->withSuccess('New client added successfully.');
    }

    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'name'              =>  'required',
            'email'             =>  'nullable|email|unique:users,email,'.$id,
            'street'            =>  'required',
            'barangay'          =>  'required',
            'mobile_number'     =>  'required|unique:users,mobile_number,'.$id,
            'registration_date' =>  'required'
        ]);

        $password_random                =   Str::random(10);;

        $data                           =   new DataHistory;
        $client                         =   User::find($id);
        $data->prev_data                =   json_encode($client);

        $client->name                   =   $request->name;
        $client->email                  =   $request->email;
        $client->mobile_number          =   $request->mobile_number;
        $client->street                 =   $request->street;
        $client->barangay               =   $request->barangay;
        $client->town                   =   $request->town;
        $client->province               =   $request->province;
        $client->registration_date      =   $request->registration_date;
        $client->user_type              =   'client';
        $client->added_by               =   \Auth::user()->id;
        $client->referred_by            =   $request->referral;
        $client->password               =   \Hash::make($password_random);
        $client->branch_id              =   env('DEFAULT_BRANCH');
        $client->save();
        
        $data->type                     =   'client';
        $data->description              =   'Updated client.';
        $data->new_data                 =   json_encode($client);
        $data->user_id                  =   \Auth::user()->id;
        $data->branch_id                =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('clients')->withSuccess('Client updated successfully.');
    }

    public function resetPassword($id)
    {
        $password_random    =   Str::random(10);
        $user               =   User::find($id);
        $client             =   $user;
        $user->password     =   \Hash::make($password_random);
        $user->save();

        $data               =   new DataHistory;
        $data->type         =   'client';
        $data->description  =   'Reset password of ' . $client->name;
        $data->new_data     =   json_encode($user);
        $data->prev_data    =   json_encode($client);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        if(env('APP_ENV') == 'production'){
            if($client->email){
                Mail::to($client->email)->queue(new SendPasswordResetMail($client->name, $client->username, $password_random));
            }
        }
        
        return response()->json(['message' => 'password reset']);
    }

    public function approveClient($id)
    {
        $user                   =   User::find($id);
        $client                 =   $user;
        $user->status           =   'active';
        $user->approved_by     =   \Auth::user()->id;
        $user->approval_date    =   Carbon::now()->toDateString();
        $user->save();

        $data               =   new DataHistory;
        $data->type         =   'client';
        $data->description  =   'approve client ' . $client->name;
        $data->new_data     =   json_encode($user);
        $data->prev_data    =   json_encode($client);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();
        
        return response()->json(['message' => 'approved client']);
    }
}
