<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FavoriteResource;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Term $term)
    {
        $user = Auth::user();

        if ($user->favorites()->toggle($term->id)) {
            return response()->json(['message' => 'Ózgeris tabıslı ámelge asırıldı']);
        }

        return response()->json(['message' => 'Qátelik júz berdi'], 400);
    }

    public function user_favorites()
    {
        $favorites = auth()->user()->favorites()->paginate(5);

        return FavoriteResource::collection($favorites);
    }
}
