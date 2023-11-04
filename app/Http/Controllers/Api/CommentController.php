<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Models\Comment;
use App\Models\Term;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($term_id)
    {
        return Comment::all()->where('term_id', $term_id);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request)
    {
        $comment = $request->validated();
        $comment['user_id'] = auth()->user()->id;
        Comment::create($comment);
        return response()->json(['message' => 'Komment jaratildi', 'comment' => $comment], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $comment->update($request->validated());
        return response()->json(['message' => 'Komment jańalandi', 'comment' => $comment], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        //
    }
}
