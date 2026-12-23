<?php

namespace App\Http\Resources;

use App\Models\OurService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OurService
 */
class OurServiceResource extends JsonResource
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
            'visibility' => $this->visibility,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'features' => $this->features,
            'hero_image' => $this->hero_image,
            'social_image' => $this->social_image,
            'button_label' => $this->button_label,
            'button_link' => $this->button_link,
            'highlighted_word' => $this->highlighted_word,
            'eye_brow' => $this->eye_brow,
            'icon' => $this->icon,
            'description' => $this->description,
            'headline' => $this->headline,
            'heading' => $this->heading,
            'accent_colour' => $this->accent_colour,
            'is_published' => $this->is_published,
        ];
    }
}
