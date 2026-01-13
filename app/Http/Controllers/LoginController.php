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
            if($user->branch_id != env('DEFAULT_BRANCH') && $user->id !== 8068 && $user->id !== 4342 && $user->id !== 8396){
                Auth::logout();
                return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
            }

            if ($user->status == 'active' && $user->user_type !== 'client'){
                // Redirect based on user role
                switch ($user->user_type) {
                    case 'cashier':
                        return redirect()->route('billing.index'); // Redirect cashier
                    case 'admin':
                        return redirect()->intended('/'); // Redirect admin
                    default:
                        return redirect()->intended('/'); // Default redirect
                }
            } else if ($user->status !== 'active' || $user->user_type == 'client'){
                Auth::logout();
                return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
            } else {
                Auth::logout();
                return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
            }
        }else{
            return back()->withInput($request->only('email'))->withError("Oops! We can't find your account.");
        }
    }
}
