<?php

namespace App\Http\Resources;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Team
 */
class TeamResource extends JsonResource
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
            'name' => $this->name,
            'role' => $this->role,
            'position' => $this->position,
            'bio' => $this->bio,
            'email' => $this->email,
            'profile_image' => $this->profile_image,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'social_image' => $this->social_image,
            'social_link' => $this->social_link,
            'is_published' => $this->is_published,
        ];
    }
}
