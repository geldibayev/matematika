<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Term;
use App\Models\TermCategory;
use Illuminate\Http\Request;

class WordController extends Controller
{
    public function word_list(Request $request)
    {
        $book = $request->integer('book') === 2 ? 2 : 1;
        $categories = TermCategory::withWhereHas('terms', fn ($query) => $query->where('book_id', $book))->get();
        $book_counts = Term::selectRaw('book_id, count(*) as total')
            ->groupBy('book_id')
            ->pluck('total', 'book_id');

        return view('frontend.words', compact('categories', 'book', 'book_counts'));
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
