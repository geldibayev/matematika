<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Term;
use Illuminate\Http\Request;

class TermController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Term::all();
    }

    /**
     * Display the specified resource.
     */
    public function show(Term $term)
    {
        return $term;
    }

    public function search(Request $request)
    {
        return $request;
    }
}
