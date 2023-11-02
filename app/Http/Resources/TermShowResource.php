<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TermShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'term_qq' => $this->term_qq,
            'term_ru' => $this->term_ru,
            'term_en' => $this->term_en,
            'views' => $this->views,
            'katex' => $this->katex,
            'img' => $this->img,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'category' => [
                'category_id' => $this->category->id,
                'category_name' => $this->category->category_name,
            ],
            'comments' => $this->comments->map(function ($comment) {
                return [
                    'comment_id' => $comment->id,
                    'content' => $comment->content,
                    'created_at' => $comment->created_at,
                    'updated_at' => $comment->updated_at,
                    'user' => [
                        'user_id' => $comment->user->id,
                        'user_name' => $comment->user->name,
                    ],
                ];
            }),
        ];
    }
}
