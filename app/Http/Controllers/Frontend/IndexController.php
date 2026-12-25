<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\TermShowResource;
use App\Models\Comment;
use App\Models\Term;
use App\Models\TermCategory;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function tex() {}

    public function comment(Request $request, $term_id)
    {
        if (auth()->check()) {
            if (auth()->user()->roles[0]->name != 'user') {
                if (strlen($request->message)) {
                    $comment = new Comment;
                    $comment->term_id = $term_id;
                    $comment->content = $request->message;
                    $comment->user_id = auth()->id();
                    $comment->save();
                }
            }
        }

        return redirect()->back();
    }

    public function bookmark($term_id)
    {
        if (auth()->check()) {
            $fav = DB::table('favorites')
                ->where('user_id', auth()->id())
                ->where('term_id', $term_id)->count();
            $message = '';
            $status = false;
            if ($fav) {
                DB::table('favorites')
                    ->where('user_id', auth()->id())
                    ->where('term_id', $term_id)->delete();
                $message = 'Bul termin «Saqlanǵanlar» diziminen óshirildi!';
            } else {
                DB::table('favorites')->insert([
                    'user_id' => auth()->id(),
                    'term_id' => $term_id,
                    'created_at' => DB::raw('NOW()'),
                    'updated_at' => DB::raw('NOW()'),
                ]);
                $message = 'Bul termin «Saqlanǵanlar» dizimine qosıldı!';
                $status = true;
            }

            return response()->json([
                'status' => $status,
                'message' => $message,
            ]);
        }
    }

    public function index()
    {
        $categories = TermCategory::all()->toArray();
        $terms = DB::table('terms')
            ->select('id', 'term_qq', 'term_ru', 'term_en')
            ->get()->toArray();
        $terms_data = "[\n";
        foreach ($terms as $term) {
            $terms_data .= "{ id: \"$term->id\", karakalpak: \"$term->term_qq\", russian: \"$term->term_qq\", english: \"$term->term_qq\" },";
        }
        $more = Term::orderBy('views', 'desc')->take(5)->get();
        $views_count = 0;
        $views = Term::all();
        foreach ($views as $view) {
            $views_count += $view->views;
        }
        $counter = [
            'users' => DB::table('users')->count(),
            'terms' => DB::table('terms')->count(),
            'comments' => DB::table('comments')->count(),
            'views' => $views_count,
        ];
        $terms_data .= "\n]";

        return view('frontend.index', [
            'categories' => $categories,
            'term_array' => $terms_data,
            'more' => $more,
            'counter' => $counter,
        ]);
    }

    public function category(Request $request, $category_id)
    {
        $book = $request->integer('book') === 2 ? 2 : 1;
        $category = TermCategory::where('id', $category_id)->first()->toArray();
        $terms = Term::where('category_id', $category_id)
            ->where('book_id', $book)
            ->get(['id', 'term_qq', 'term_ru', 'term_en', 'views'])
            ->sortBy(fn (Term $term) => $term->sortKey(), SORT_STRING);
        $page = LengthAwarePaginator::resolveCurrentPage();
        $terms = new LengthAwarePaginator($terms->forPage($page, 10), $terms->count(), 10, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        return view('frontend.category', [
            'category' => $category,
            'terms' => $terms,
            'book' => $book,
            'book_counts' => Term::where('category_id', $category_id)
                ->selectRaw('book_id, count(*) as total')
                ->groupBy('book_id')
                ->pluck('total', 'book_id'),
        ]);
    }

    public function term($term_id)
    {
        $user_role = (auth()->check()) ? auth()->user()->roles[0]->name : null;
        $term = Term::where('id', $term_id)
            ->with('images')
            ->with('comments')
            ->with('category')
            ->first();
        $term->increment('views');
        $fav = DB::table('favorites')
            ->where('user_id', auth()->id())
            ->where('term_id', $term_id)->count();

        return view('frontend.term', [
            'data' => new TermShowResource($term),
            'user_role' => $user_role,
            'bookmark' => $fav ? 'fa' : 'far',
        ]);
    }
}
