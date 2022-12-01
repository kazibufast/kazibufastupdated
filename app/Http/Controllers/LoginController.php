<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        $this->validate($request, [
            'email'  =>  'required|email',
            'password'  =>  'required'
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();

            if($user->branch_id != env('DEFAULT_BRANCH')){
                Auth::logout();
                return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
            }

            if($user->status == 'active' && $user->user_type != 'client'){
                return redirect()->intended('/');
            }
            else if($user->status != 'active' || $user->user_type == 'client'){
                Auth::logout();
                return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
            }else{
                Auth::logout();
                return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
            }
        }else{
            return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
        }
    }
}
