<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DataHistory;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Mail\SendUserCredentialMail;
use App\Mail\SendPasswordResetMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function index()
    {
        $users    =   User::where('user_type', '!=','client')->where('branch_id', env('DEFAULT_BRANCH'))->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function edit($id)
    {
        if ($id) {
            $user   =   User::findOrFail($id);

            return view('users.edit', compact('user'));
        }

        return response()->json(['error' => 'Resource not found.'], 404);
    }

    public function view($id)
    {
        if ($id) {
            $user   =   User::findOrFail($id);

            return view('users.view', compact('user'));
        }

        return response()->json(['error' => 'Resource not found.'], 404);
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $user   =   User::find($id);
            $user->status = "inactive";
            $userd =   $user;
            $user->save();
            $user->delete();

            $data               =   new DataHistory;
            $data->type         =   'user';
            $data->description  =   'Deleted user ' . $userd->name;
            $data->prev_data    =   json_encode($userd);
            $data->user_id      =   \Auth::user()->id;
            $data->save();

            DB::commit();

            return response()->json(['message' => 'deleted user']);

        } catch (\Exception $exception) {
            DB::rollback();

            $errorMessage =  new \Exception($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
            return response()->json(['error' => $errorMessage], 404);
        }
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email',
            'address'           => 'required|string|max:255',
            'mobile_number'     => 'required|string|unique:users,mobile_number',
            'registration_date' => 'required|date',
            'user_type'         => 'required|in:admin,cashier,sales,technical support',
        ]);  
        
        DB::beginTransaction();

        try {
            $password_random            =   'kazibuteam';

            $user                       =   new User;
            $user->username             =   'kazibu'.Carbon::now()->format('ymdhis');
            $user->name                 =   $request->name;
            $user->email                =   $request->email;
            $user->mobile_number        =   $request->mobile_number;
            $user->address              =   $request->address;
            $user->registration_date    =   $request->registration_date;
            $user->added_by             =   \Auth::user()->id;
            $user->password             =   \Hash::make($password_random);
            $user->status               =   'active';
            $user->user_type            =   $request->user_type;
            $user->branch_id            =   env('DEFAULT_BRANCH');
            $user->save();
            
            $data               =   new DataHistory;
            $data->type         =   'user';
            $data->description  =   'Added new ' . $user->user_type;
            $data->new_data     =   json_encode($user);
            $data->user_id      =   \Auth::user()->id;
            $data->save();

            if(env('APP_ENV') == 'production'){
                if($user->email){
                    Mail::to($user->email)->queue(new SendUserCredentialMail($user->name, $user->email, $password_random));
                }
            }

            DB::commit();

            return redirect('users')->withSuccess('New user added successfully.');

        } catch (\Exception $exception) {
            DB::rollback();

            $errorMessage =  new \Exception($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
            return response()->json(['error' => $errorMessage], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'name'              =>  'required',
            'email'             =>  'required|email|unique:users,email,'.$id,
            'address'           =>  'required',
            'mobile_number'     =>  'required|unique:users,mobile_number,'.$id,
            'registration_date' =>  'required',
            'user_type'         =>  'required'
        ]);

        DB::beginTransaction();

        try {
            $password_random              =   Str::random(10);;

            $data                         =   new DataHistory;
            $user                         =   User::findOrFail($id);
            $data->prev_data              =   json_encode($user);

            $user->name                   =   $request->name;
            $user->email                  =   $request->email;
            $user->mobile_number          =   $request->mobile_number;
            $user->address                =   $request->address;
            $user->registration_date      =   $request->registration_date;
            $user->added_by               =   \Auth::user()->id;
            $user->password               =   \Hash::make($password_random);
            $user->user_type              =   $request->user_type;
            $user->branch_id              =   env('DEFAULT_BRANCH');
            $user->save();
            
            $data->type                     =   'user';
            $data->description              =   'Updated user.';
            $data->new_data                 =   json_encode($user);
            $data->user_id                  =   \Auth::user()->id;
            $data->save();

            DB::commit();

            return redirect('users')->withSuccess('User updated successfully.');

        } catch (\Exception $exception) {
            DB::rollback();

            $errorMessage =  new \Exception($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
            return response()->json(['error' => $errorMessage], 404);
        }
    }

    public function resetPassword($id)
    {
        DB::beginTransaction();

        try {
            $password_random    =   'kazibuteam';

            $user               =   User::findOrFail($id);
            $userd              =   $user;
            $user->password     =   \Hash::make($password_random);
            $user->save();

            $data               =   new DataHistory;
            $data->type         =   'user';
            $data->description  =   'Reset password of ' . $userd->name;
            $data->new_data     =   json_encode($user);
            $data->prev_data    =   json_encode($userd);
            $data->user_id      =   \Auth::user()->id;
            $data->save();

            if(env('APP_ENV') == 'production'){
                if($client->email){
                    Mail::to($userd->email)->queue(new SendPasswordResetMail($userd->name, $userd->email, $password_random));
                }
            }

            DB::commit();
            
            return response()->json(['message' => 'password reset']);

        } catch (\Exception $exception) {
            DB::rollback();

            $errorMessage =  new \Exception($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
            return response()->json(['error' => $errorMessage], 404);
        }
    }
}
