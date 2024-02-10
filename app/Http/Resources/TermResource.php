<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TermResource extends JsonResource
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
            'category' => [
                'category_id' => $this->category->id,
                'category_name' => $this->category->category_name,
            ],
            'images' => ImageResource::collection($this->images),
            'created_at' => $this->created_at->format('d.m.Y H:i:s'),
            'updated_at' => $this->updated_at->format('d.m.Y H:i:s'),
        ];
    }
}
