<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'slug',
    'visibility',
    'description',
    'intro',
    'highlighted_word',
    'eye_brow',
    'headline',
    'tag_line',
    'heading',
    'logo',
    'hero_image',
    'social_image',
    'meta_title',
    'meta_description',
    'button_label',
    'brand_colour',
    'web_link',
    'button_link',
    'tags',
    'category',
    'is_published',
])]
class Solution extends Model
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
            'tags' => 'json',
        ];
    }
}
