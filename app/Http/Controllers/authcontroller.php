<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class authcontroller extends Controller
{
    //
    public function login()
    {
        return view('login');
    }

    public function login_post(Request $request)
    {
        // var dump($request->all());
        // exit;

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai',
        ])->onlyInput('email');
    }

    public function daftar()
    {
        return view('daftar');
    }
}
