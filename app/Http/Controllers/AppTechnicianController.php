<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppTechnicianController extends Controller
{
    public function login(Request $request){
        $this->validate($request, [
            'email'  =>  'required|email',
            'password'  =>  'required'
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            $user->tokens->each(function ($token) {
                $token->delete();
            });
            $token = $user->createToken('mobile')->plainTextToken;
            $user->load('branch');
            info($token);

            if ($user->user_type == 'technician' && $user->status != 'ended'){
                return response()->json([
                    'status'    =>  'success',
                    'token'     =>  $token,
                    'user'      =>  $user
                ]); 
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not authorized or account ended'
                ], 403);
            }
        }else{
            return response()->json([
                'status'  => 'error',
                'message' => "Oops! We can't find your account."
            ], 401);
        }
    }
}
