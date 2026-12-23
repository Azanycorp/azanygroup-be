<?php

namespace App\Http\Resources;

use App\Models\Solution;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Solution
 */
class SolutionResource extends JsonResource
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
            'visibility' => $this->visibility,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'tags' => $this->tags,
            'hero_image' => $this->hero_image,
            'social_image' => $this->social_image,
            'logo' => $this->logo,
            'brand_colour' => $this->brand_colour,
            'web_link' => $this->web_link,
            'button_label' => $this->button_label,
            'button_link' => $this->button_link,
            'highlighted_word' => $this->highlighted_word,
            'eye_brow' => $this->eye_brow,
            'tag_line' => $this->tag_line,
            'headline' => $this->headline,
            'heading' => $this->heading,
            'description' => $this->description,
            'is_published' => $this->is_published,
        ];
    }
}
