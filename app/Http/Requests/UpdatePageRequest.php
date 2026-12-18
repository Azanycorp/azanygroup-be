<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;

#[FailOnUnknownFields]
class UpdatePageRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'intro' => ['required', 'string', 'max:255'],
            'body' => ['required'],
            'meta_title' => ['required', 'max:255'],
            'meta_description' => ['required', 'max:255'],
            'tags' => ['required', 'array'],
            'tags.*' => ['required', 'string', 'max:50'],
            'social_image_id' => ['nullable', 'integer', 'exists:media_rooms,id'],
            'hero_image_id' => ['nullable', 'integer', 'exists:media_rooms,id'],
            'is_published' => ['required', 'boolean'],
            'highlighted_word' => ['required', 'string'],
            'category' => ['required', 'string'],
            'eye_brow' => ['required', 'string'],
            'headline' => ['required', 'string'],
        ];
    }
}
