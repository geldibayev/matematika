<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use function Termwind\renderUsing;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['users'] = User::all();
        return view('admin.user.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['roles'] = Role::where('id', '<>', 1)->get();
        return view('admin.user.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->except('_token', 'role_id'));
        $user->assignRole(Role::find($request->role_id)->name);
        return redirect(route('users.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $data['user'] = $user;
        $data['roles'] = Role::where('id', '<>', 1)->get();
        $data['user_role_id'] = $user->roles->pluck('id')[0];
        return view('admin.user.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->except('_token', 'role_id', '_method');
        if ($data['password'] === null)
            unset($data['password']);
        $user->update($data);
        $user->syncRoles(Role::find($request->role_id)->name);
        return redirect(route('users.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect(route('users.index'));
    }

    public function password_change() {
        return view('admin.user.change');
    }

    public function password_save(Request $request) {
        $request->validate([
            'password' => 'required|min:8|max:150|confirmed',
        ], [
            'password.required' => 'Parol kiritiliwi shárt',
            'password.min' => 'Simvollardıń minimal sanı 8',
            'password.max' => 'Simvollardıń maksimal sanı 150',
            'password.confirmed' => 'Paroller mas kelmedi',
        ]);

        $user = User::find(Auth::user()->getAuthIdentifier());
        $user->update($request->only('password'));

        return redirect(route('admin'));
    }

    public function profile() {
        $data['user'] = User::find(Auth::user()->getAuthIdentifier());
        return view('admin.user.info', $data);
    }
}
