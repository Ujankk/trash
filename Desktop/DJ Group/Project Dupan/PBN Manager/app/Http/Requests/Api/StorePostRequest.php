<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Store Post Request
 * 
 * Validation rules for creating a new post via API.
 * 
 * @property string $content The main content of the post (required)
 * @property string|null $title The title of the post (optional, max 255 characters)
 * @property string|null $meta_slug SEO-friendly slug (optional, max 255 characters)
 * @property string|null $meta_focus_keyphrase Focus keyphrase for SEO (optional, max 255 characters)
 * @property string|null $meta_description Meta description for SEO (optional)
 * @property string|null $featured_image_url URL of the featured image (optional, must be valid URL)
 * @property string|null $keyword Name of the keyword from keywords table (optional, must exist)
 */
class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'content' => 'required|string',
            'title' => 'nullable|string|max:255',
            'meta_slug' => 'nullable|string|max:255',
            'meta_focus_keyphrase' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'featured_image_url' => 'nullable|url',
            'keyword' => 'nullable|string|exists:keywords,name',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'content.required' => 'Content is required',
            'content.string' => 'Content must be a string',
            'title.max' => 'Title cannot exceed 255 characters',
            'featured_image_url.url' => 'Featured image URL must be a valid URL',
            'keyword.exists' => 'The selected keyword does not exist.',
        ];
    }
}

