<?php

namespace App\Http\Resources;

use App\Http\Resources\CommentResource;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name
            ],
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            'likes_count' => $this->likes()->count(),
'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
