<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
             'id' => $this->id,
             'title' => $this->title ,
             'note' => $this->note,
             'user_id' => $this->user_id
        ];

    }
}
