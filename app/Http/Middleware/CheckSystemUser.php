<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSystemUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function __construct()
    {
        $this->auth = Auth::user();
    }

    public function handle(Request $request, Closure $next)
    {
        $user_type = $this->auth->user_type;

        if($user_type !== 'admin' || $user_type !== 'agent' || $user_type !== 'tech_support' || $user_type !== 'sales' || $status !== 1){
        }

        return $next($request);
    }
}
