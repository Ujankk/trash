<?php

namespace App\Http\Requests\Website\Post;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWebsitePostRequest extends FormRequest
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
            'title' => 'required',
            'content' => 'required',
            'status' => 'required',
            'featured_image_file' => 'image|nullable',
            'featured_image_url' => 'url|nullable',
            'categories' => 'array|nullable',
            'tags' => 'array|nullable',
            'meta_slug' => 'nullable',
            'meta_focus_keyphrase' => 'nullable',
            'meta_description' => 'nullable',
        ];
    }

    /**
     * Get the validated data from the request.
     *
     * @param  array|int|string|null  $key
     * @param  mixed  $default
     * @return mixed
     */
    public function validated($key = null, $default = null)
    {
        $data = data_get($this->validator->validated(), $key, $default);

        return array_merge($data, [
            'categories' => $this->categories ?? [],
            'tags' => $this->tags ?? [],
            'featured_image_file' => $this->has('featured_image_file') ? $this->featured_image_file : null
        ]);
    }
}
