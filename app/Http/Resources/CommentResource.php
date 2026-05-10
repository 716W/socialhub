<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id , 
            'post_id' => $this->post_id,
            'content' => $this->content ,
            'is_approved' => $this->is_approved,
            'author' => $this->user->name ,
            'commented_at' => $this->created_at->format('Y-m-d H:i') ,
        ];
    }
}
