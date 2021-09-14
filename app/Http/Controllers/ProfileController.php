<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DataHistory;

class ProfileController extends Controller
{
    public function index()
    {
        $user   =   User::find(\Auth::user()->id);
        return view('profile.profile', compact('user'));
    }

    public function settings()
    {
        $user   =   User::find(\Auth::user()->id);
        return view('profile.settings', compact('user'));
    }

    public function updateProfile(Request $request, $id)
    {
        $this->validate($request,[
            'name'              =>  'required',
            'email'             =>  'required|email|unique:users,email,'.$id,
            'address'           =>  'required',
            'mobile_number'     =>  'required|unique:users,mobile_number,'.$id,
        ]);


        $data                         =   new DataHistory;
        $user                         =   User::find($id);
        $data->prev_data              =   json_encode($user);

        $user->name                   =   $request->name;
        $user->email                  =   $request->email;
        $user->mobile_number          =   $request->mobile_number;
        $user->address                =   $request->address;
        $user->save();
        
        $data->type                     =   'profile';
        $data->description              =   'Updated profile.';
        $data->new_data                 =   json_encode($user);
        $data->user_id                  =   \Auth::user()->id;
        $data->branch_id                =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('profile')->withSuccess('Profile updated successfully.');
    }

    public function updateSettings(Request $request, $id)
    {
        $this->validate($request,[
            'current_password'  =>  'required',
            'password'          =>  'required|confirmed'
        ]);

        $user               =   User::find($id);

        if (!\Hash::check($request->current_password, $user->password)) {
            return redirect('profile/settings')->with('wrong_password', "The password you entered do not match our records.");
        }

        $data               =   new DataHistory;
        $data->prev_data    =   json_encode($user);

        $user->password     =   \Hash::make($request->password);
        $user->save();
        
        $data->type         =   'profile';
        $data->description  =   'Updated password.';
        $data->new_data     =   json_encode($user);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('profile/settings')->withSuccess('Password updated successfully.');
    }
}
