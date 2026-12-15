<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;

#[FailOnUnknownFields]
class UpdateOurServiceRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'intro' => ['required', 'string', 'max:255'],
            'description' => ['required'],
            'meta_title' => ['required', 'max:255'],
            'meta_description' => ['required', 'max:255'],
            'features' => ['required', 'array'],
            'features.*' => ['required', 'string', 'max:50'],
            'social_image_id' => ['nullable', 'integer', 'exists:media_rooms,id'],
            'hero_image_id' => ['nullable', 'integer', 'exists:media_rooms,id'],
            'is_published' => ['required', 'boolean'],
            'visibility' => ['required', 'string'],
            'highlighted_word' => ['required', 'string'],
            'eye_brow' => ['required', 'string'],
            'icon' => ['required', 'string'],
            'headline' => ['required', 'string'],
            'heading' => ['required', 'string'],
            'button_label' => ['required', 'string'],
            'button_link' => ['required', 'string'],
        ];
    }
}
