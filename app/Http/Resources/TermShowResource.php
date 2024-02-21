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
        $user = auth()->guard('sanctum')->user();
        return [
            'id' => $this->id,
            'term_qq' => $this->term_qq,
            'term_ru' => $this->term_ru,
            'term_en' => $this->term_en,
            'views' => $this->views,
            'katex' => $this->katex,
            'created_at' => $this->created_at->format('d.m.Y H:i:s'),
            'updated_at' => $this->updated_at->format('d.m.Y H:i:s'),
            'category' => new CategoryResource($this->category),
            'comments' => CommentListResource::collection($this->comments),
            'images' => ImageResource::collection($this->images),
            'is_saved' => $user ? $user->favorites->contains($this->id) : false,
        ];
    }
}
