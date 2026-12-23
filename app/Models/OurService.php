<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'slug',
    'visibility',
    'category',
    'description',
    'intro',
    'highlighted_word',
    'eye_brow',
    'icon',
    'headline',
    'heading',
    'hero_image',
    'social_image',
    'meta_title',
    'meta_description',
    'button_label',
    'button_link',
    'features',
    'accent_colour',
    'is_published',
])]
class OurService extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'features' => 'json',
        ];
    }
}
