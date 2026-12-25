<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\TermShowResource;
use App\Models\Comment;
use App\Models\Term;
use App\Models\TermCategory;
use Illuminate\Http\JsonResponse;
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
        $more = Term::orderBy('views', 'desc')->take(5)->get();
        $counter = [
            'users' => DB::table('users')->count(),
            'terms' => DB::table('terms')->count(),
            'comments' => DB::table('comments')->count(),
            'views' => Term::sum('views'),
        ];

        return view('frontend.index', [
            'categories' => $categories,
            'more' => $more,
            'counter' => $counter,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->validate(['q' => 'required|string|min:2|max:100'])['q'];
        $like = addcslashes($query, '%_\\').'%';

        $terms = Term::select('id', 'term_qq', 'term_ru', 'term_en', 'book_id')
            ->selectRaw(
                'case when ? in (term_qq, term_ru, term_en) then 0
                    when term_qq like ? or term_ru like ? or term_en like ? then 1 else 2 end as match_rank',
                [$query, $like, $like, $like]
            )
            ->whereAny(['term_qq', 'term_ru', 'term_en'], 'like', "%$like")
            ->get()
            ->sortBy(fn (Term $term) => $term->match_rank.$term->sortKey(), SORT_STRING)
            ->take(20)
            ->values();

        return response()->json($terms->map(fn (Term $term) => [
            'url' => url('/term/'.$term->id),
            'term_qq' => $term->term_qq,
            'term_ru' => $term->term_ru,
            'term_en' => $term->term_en,
            'book' => Term::BOOKS[$term->book_id],
        ]));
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
            ->firstOrFail();
        $term->increment('views');
        $fav = DB::table('favorites')
            ->where('user_id', auth()->id())
            ->where('term_id', $term_id)->count();

        $siblings = Term::where('category_id', $term->category_id)
            ->where('book_id', $term->book_id)
            ->get(['id', 'term_qq'])
            ->sortBy(fn (Term $sibling) => $sibling->sortKey(), SORT_STRING)
            ->values();
        $position = $siblings->search(fn (Term $sibling) => $sibling->id === $term->id);

        return view('frontend.term', [
            'data' => new TermShowResource($term),
            'user_role' => $user_role,
            'bookmark' => $fav ? 'fa' : 'far',
            'definition' => $term->definitionHtml(),
            'previous' => $position > 0 ? $siblings[$position - 1] : null,
            'next' => $siblings[$position + 1] ?? null,
        ]);
    }
}
