<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect based on role
            $role = auth()->user()->role;
            if ($role === 'PIC') {
                return redirect()->intended('/pic');
            } elseif ($role === 'QMS') {
                return redirect()->intended('/qms');
            } elseif ($role === 'Manager') {
                return redirect()->intended('/manager');
            } else {
                return redirect()->intended('/staff');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
