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
        $cats = TermCategory::all();
        $data = [];
        foreach ($cats as $cat) {
            $item = Term::where('category_id', $cat->id)->get()->toArray();
            $data[$cat->category_name] = $item;
        }
        return view('frontend.words', ['data' => $data]);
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
