<?php

namespace App\Http\Resources;

use App\Models\MediaRoom;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin MediaRoom
 */
class MediaRoomResource extends JsonResource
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
            'category' => $this->category,
            'file_path' => $this->file_path,
            'title' => $this->title,
            'caption' => $this->caption,          
        ];
    }
}
