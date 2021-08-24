<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $clients    =   User::where('user_type', 'client')->count();
        return view('dashboard', compact('clients'));
    }
}
