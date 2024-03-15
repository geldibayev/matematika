<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Term;
use App\Models\TermCategory;
use Illuminate\Http\Request;

class WordController extends Controller
{
    public function word_list()
    {
        $categories = TermCategory::all();
        return view('frontend.words', compact('categories'));
    }

    public function symbols()
    {
        return view('frontend.symbols');
    }

    public function scientists()
    {
        return view('frontend.scientists');
    }

    public function about()
    {
        return view('frontend.about');
    }
}
