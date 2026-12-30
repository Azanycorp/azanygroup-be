<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\Attributes\FailOnUnknownFields;
use Illuminate\Foundation\Http\FormRequest;

#[FailOnUnknownFields]
class UpdateFaqRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'section' => ['required', 'string', 'max:255'],
            'question' => ['required', 'string'],
            'answer' => ['required'],
            'is_published' => ['required', 'boolean'],
        ];
    }
}
