<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;

#[FailOnUnknownFields]
class UpdateMemberRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'bio' => ['required', 'string', 'max:255'],
            'meta_title' => ['required', 'max:255'],
            'email' => ['required', 'max:255'],
            'position' => ['required', 'max:255'],
            'meta_description' => ['required', 'max:255'],
            'social_image_id' => ['nullable', 'integer', 'exists:media_rooms,id'],
            'profile_image_id' => ['nullable', 'integer', 'exists:media_rooms,id'],
            'social_link' => ['nullable', 'url'],
            'is_published' => ['required', 'boolean'],
        ];
    }
}
