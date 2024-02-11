<?php

namespace App\Http\Controllers;

use App\Models\Term;
use Illuminate\Http\Request;

class WebViewController extends Controller
{
    public function index(Term $term)
    {
        return view('web', compact('term'));
    }
}
