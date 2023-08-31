<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function home() {
        return view('admin.dashboard');
    }

    public function login() {
        return view('admin.auth.login');
    }

    public function login_check(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->hasRole(['admin', 'super_admin'])) {
                $request->session()->regenerate();
                return redirect(route('admin'));
            } else {
                Auth::logout();
                return redirect(route('login'));
            }
        }

        return back()->withErrors([
            'email' => 'Login yamasa parol qáte',
            'email.required' => 'Login kiritiliwi shárt',
        ])->onlyInput('email');
    }

    public function logout()
    {
        Auth::logout();
        return redirect(route('login'));
    }
}
