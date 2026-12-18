<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'category',
    'slug',
    'body',
    'intro',
    'highlighted_word',
    'eye_brow',
    'headline',
    'hero_image',
    'social_image',
    'meta_title',
    'meta_description',
    'tags',
    'is_published',
])]
class SitePage extends Model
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
