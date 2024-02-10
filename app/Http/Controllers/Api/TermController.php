<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryCollection;
use App\Http\Resources\TermCollection;
use App\Http\Resources\TermResource;
use App\Http\Resources\TermShowResource;
use App\Models\Term;
use App\Models\TermCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\Paginator;

class TermController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : ResourceCollection
    {
        $terms = Term::orderBy('views', 'desc')->get();
        return TermResource::collection(new Paginator($terms, 10));
    }

    /**
     * Display the specified resource.
     */
    public function show(Term $term)
    {
        $term->increment('views');

        return new TermShowResource($term);
    }

    public function search(Request $request) : ResourceCollection
    {
        $search = $request->input('search');
        return TermResource::collection(
            new Paginator(
                Term::where('term_qq', 'like', '%' . $search . '%')
                    ->orWhere('term_ru', 'like', '%' . $search . '%')
                    ->orWhere('term_en', 'like', '%' . $search . '%')
                    ->get(),
                10
            ));
    }

    public function category(Request $request, $category_id)
    {
        $terms = Term::where('category_id', $category_id)->get();
        return new TermCollection(new Paginator($terms, 10));
    }

    public function categories()
    {
        return TermCategory::select('id', 'category_name')->get();
    }
}
