<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstagramPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }

    public function rules(): array
    {
        return [
            'link_post' => 'required|url|max:255',
            'thumbnail_url' => 'nullable|url',
            'caption' => 'nullable|string|max:700',
            'author_name' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:5000',
            'oembed_html' => 'nullable|string',
            'urutan' => 'required|integer|min:1|max:3',
        ];
    }
}
