<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'sources' => 'nullable|array',
            'sources.*' => 'string|in:newsapi,guardian,nytimes',
            'categories' => 'nullable|array',
            'categories.*' => 'string|max:100',
            'authors' => 'nullable|array',
            'authors.*' => 'string|max:255',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'sources.*.in' => 'Invalid source. Available sources: newsapi, guardian, nytimes',
            'to.after_or_equal' => 'End date must be after or equal to start date',
        ];
    }
}