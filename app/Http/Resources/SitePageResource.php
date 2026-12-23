<?php

namespace App\Http\Resources;

use App\Models\SitePage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin SitePage
 */
class SitePageResource extends JsonResource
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
            'title' => $this->title,
            'slug' => $this->slug,
            'intro' => $this->intro,
            'category' => $this->category,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'tags' => $this->tags,
            'hero_image' => $this->hero_image,
            'social_image' => $this->social_image,
            'highlighted_word' => $this->highlighted_word,
            'eye_brow' => $this->eye_brow,
            'headline' => $this->headline,
            'body' => $this->body,
            'is_published' => $this->is_published,
        ];
    }
}
