<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;

#[FailOnUnknownFields]
class NewBlogRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string'],
            'long_description' => ['required'],
            'meta_title' => ['required'],
            'meta_description' => ['required'],
            'tags' => ['required', 'array'],
            'social_image' => ['required','image','mimes:jpeg,png,jpg','max:2048'],
            'cover_image' => ['required','image','mimes:jpeg,png,jpg','max:2048'],
            'is_published' => ['required', 'boolean'],
        ];
    }
}
