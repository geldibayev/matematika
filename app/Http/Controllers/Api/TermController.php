<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TermCollection;
use App\Http\Resources\TermResource;
use App\Http\Resources\TermShowResource;
use App\Models\Term;
use App\Models\TermCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TermController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): ResourceCollection
    {
        $terms = Term::orderBy('views', 'desc')->with('images')->get();

        return TermResource::collection($terms);
    }

    /**
     * Display the specified resource.
     */
    public function show(Term $term)
    {
        $term->increment('views');

        return new TermShowResource($term);
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $terms = Term::where('term_qq', 'like', $search.'%')
            ->orWhere('term_ru', 'like', $search.'%')
            ->orWhere('term_en', 'like', $search.'%')
            ->get()
            ->sortBy(fn (Term $term) => $term->sortKey(), SORT_STRING)
            ->values();

        if ($terms->isEmpty()) {
            return response()->json([
                'message' => 'Maǵlıwmat tabılmadı',
            ], 404);
        }

        return TermResource::collection($terms);
    }

    public function category(Request $request, $category_id)
    {
        $terms = Term::where('category_id', $category_id)->get()
            ->sortBy(fn (Term $term) => $term->sortKey(), SORT_STRING)
            ->values();
        if ($terms->isEmpty()) {
            return response()->json([
                'message' => 'Maǵlıwmat tabılmadı',
            ], 404);
        }

        return new TermCollection($terms);
    }

    public function categories()
    {
        return TermCategory::select('id', 'category_name')->get();
    }
}
