<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImageRequest;
use App\Http\Requests\StoreTermRequest;
use App\Http\Requests\UpdateTermRequest;
use App\Models\Term;
use App\Models\TermCategory;
use App\Models\TikzImage;
use Illuminate\Support\Facades\Auth;

class TermController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['terms'] = Term::with(['category', 'user:id,name'])
            ->get(['id', 'term_qq', 'category_id', 'book_id', 'user_id', 'created_at', 'updated_at'])
            ->sortBy(fn (Term $term) => $term->sortKey(), SORT_STRING);

        return view('admin.term.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['categories'] = TermCategory::all();

        return view('admin.term.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTermRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::user()->getAuthIdentifier();
        Term::create($data);

        return redirect(route('terms.create'))->withInput($request->only('book_id'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Term $term)
    {
        $data['term'] = $term;

        return view('admin.term.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Term $term)
    {
        $data['term'] = $term;
        $data['categories'] = TermCategory::all();

        return view('admin.term.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTermRequest $request, Term $term)
    {
        $term->update($request->validated());

        return redirect(route('terms.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Term $term)
    {
        $term->delete();

        return redirect(route('terms.index'));
    }

    public function getImage(Term $term)
    {
        return view('admin.term.image', compact('term'));
    }

    public function saveImage(StoreImageRequest $request, Term $term)
    {
        $files = $request->file('files');
        foreach ($files as $file) {
            TikzImage::create([
                'url' => $file->store('images', 'public'),
                'term_id' => $term->id,
            ]);
        }

        return redirect(route('terms.image.get', $term));
    }

    public function deleteImage(Term $term, TikzImage $img)
    {
        $img->delete();

        return redirect(route('terms.image.get', $term));
    }
}
