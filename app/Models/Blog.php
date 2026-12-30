<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'short_description', 'slug', 'category', 'author', 'long_description', 'is_published', 'meta_title', 'meta_description', 'cover_image', 'social_image', 'tags', 'published_date', 'reading_time', 'featured_status'])]

class Blog extends Model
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
