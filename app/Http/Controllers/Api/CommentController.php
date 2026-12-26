<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentListResource;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Term;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function show(Term $term)
    {
        return CommentListResource::collection($term->comments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->user()->id;
        $comment = Comment::create($data);

        return response()->json(['message' => 'Komment jaratildi', 'comment' => new CommentResource($comment)], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        Gate::authorize('update', $comment);
        $comment->update($request->validated());

        return response()->json(['message' => 'Komment jańalandi', 'comment' => new CommentResource($comment)], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);
        $comment->delete();

        return response()->json(['message' => 'Komment óshirildi']);
    }
}
