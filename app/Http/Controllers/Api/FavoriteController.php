<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FavoriteResource;
use App\Models\Favorite;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Term $term)
    {
        $user = Auth::user();

        if ($user->favorites()->toggle($term->id)) {
            return response()->json(['message' => 'Favorite status toggled successfully']);
        }

        return response()->json(['message' => 'Failed to toggle favorite'], 400);
    }

    public function user_favorites()
    {
        $user = Auth::user();
        return FavoriteResource::collection(new Paginator($user->favorites, 5));
    }
}
