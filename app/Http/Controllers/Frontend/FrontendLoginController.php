<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontendLoginController extends Controller
{
    public function login()
    {
        return view('frontend.auth.login');
    }

    public function login_post(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()) {
                $request->session()->regenerate();
                return redirect('/');
            } else {
                Auth::logout();
                return redirect('/login');
            }
        }

        return back()->withErrors([
            'email' => 'Login yamasa parol qáte',
            'email.required' => 'Login kiritiliwi shárt',
        ])->onlyInput('email');
    }
}
