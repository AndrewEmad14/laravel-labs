<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'author_name'=> $this->author->name,
            'content'=> $this->content,
            'comments'=>$this->comments(),
            'likes'=>$this->likes()
        ];
    }
}
