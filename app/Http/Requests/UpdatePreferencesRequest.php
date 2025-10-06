<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'preferred_sources' => 'nullable|array',
            'preferred_sources.*' => 'string|in:newsapi,guardian,nytimes',
            'preferred_categories' => 'nullable|array',
            'preferred_categories.*' => 'string|max:100',
            'preferred_authors' => 'nullable|array',
            'preferred_authors.*' => 'string|max:255',
        ];
    }
}