<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Term;
use App\Models\TermCategory;
use Illuminate\Http\Request;

class TermController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Term::orderBy('views', 'desc')->get();
    }

    /**
     * Display the specified resource.
     */
    public function show(Term $term)
    {
        $term->increment('views');
        return $term;
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        return Term::where('term_qq', 'like', '%' . $search . '%')
            ->orWhere('term_ru', 'like', '%' . $search . '%')
            ->orWhere('term_en', 'like', '%' . $search . '%')
            ->get();
    }

    public function category(Request $request, $category_id)
    {
        return Term::where('category_id', $category_id)->get();
    }

    public function categories()
    {
        return TermCategory::all();
    }
}
