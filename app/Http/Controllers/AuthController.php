<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function signin(Request $request)
    {
        // After clicking Sign In, redirect to /home
        return redirect()->route('home');
    }

}
