<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class FrontendRegisterController extends Controller
{
    public function register()
    {
        if (!auth()->check()) {
            return view('frontend.auth.register');
        } else return redirect('/');
    }

    public function register_post(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'password' => 'required',
            'email' => 'required|email|unique:users',
        ], [
            'name' => 'Paydalanıwshı ushın «Paydalanıwshı atı» toltırılmaǵan!',
            'email' => 'Paydalanıwshı ushın «Elektron pochta» toltırılmaǵan!',
            'password' => 'Paydalanıwshı ushın «Parol» toltırılmaǵan!',
        ]);

        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        $user->save();
        $user->syncRoles(['user']);
        Auth::login($user);
        return redirect('/');
    }
}
