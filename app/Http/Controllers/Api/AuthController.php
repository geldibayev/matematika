<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ApiUserLoginRequest;
use App\Http\Requests\ApiUserRegisterRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(ApiUserRegisterRequest $request): JsonResponse
    {
        $user = User::create($request->validated());
        $user->assignRole('user');
        $token = $user->createToken($user->name)->plainTextToken;
        return response()->json(['token' => $token]);
    }

    public function login(ApiUserLoginRequest $request) : JsonResponse
    {
        if(Auth::attempt($request->validated())) {
            $user = User::where('email', $request->email)->first();

            if ($user->hasRole('user') || $user->hasRole('commentator')) {
                $token = $user->createToken('authToken')->plainTextToken;
                return response()->json(['token' => $token], 200);
            }
        }
        return response()->json(['error' => 'Login yamasa parol qáte'], 401);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Siz sistemadan shıqtıńız ']);
    }
}
