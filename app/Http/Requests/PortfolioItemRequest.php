<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PortfolioItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_owner;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1500'],
            'category' => ['required', 'string', 'max:80'],
            'tech_stack' => ['nullable', 'string', 'max:180'],
            'thumbnail_path' => ['nullable', 'string', 'max:255'],
            'project_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please provide a project title.',
            'description.required' => 'Please write a short project description.',
            'category.required' => 'Please pick a project category.',
            'project_url.url' => 'Enter a valid URL starting with https:// or http://.',
        ];
    }
}
