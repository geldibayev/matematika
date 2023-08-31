<?php

namespace App\Http\Controllers;

use App\Models\Term;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function home() {
        $data['terms'] = Term::all();
        $adminRole = Role::where('name', 'admin')->first();
        $data['users'] = User::role([$adminRole->id])->get();
        return view('admin.dashboard', $data);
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
