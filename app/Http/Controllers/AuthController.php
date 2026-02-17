<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
               return redirect('/admin/dashboard');
            }

            if (Auth::user()->role === 'petugas') {
                return redirect('/petugas/dashboard');
            }

            if (Auth::user()->role === 'owner') {
               return redirect('/owner/dashboard');
            }
        }

        return back()->withErrors([
            'username' => 'Login gagal'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
