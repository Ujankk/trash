<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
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
            'source' => 'nullable|string|in:AI,Manual',
            'status' => 'nullable|string|in:review,ready',
            'featured_image_file' => 'image|nullable',
            'featured_image_url' => 'nullable|url',
            'categories' => 'array|nullable',
            'tags' => 'array|nullable',
            'meta_slug' => 'nullable',
            'meta_focus_keyphrase' => 'nullable',
            'meta_description' => 'nullable',
            'keyword_id' => 'nullable|exists:keywords,id',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('source') && $this->source === '') {
            $this->merge(['source' => null]);
        }
        if ($this->has('status') && $this->status === '') {
            $this->merge(['status' => null]);
        }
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
        ]);
    }

    public function getFeaturedImageSource(): string
    {
        return $this->featured_image_url ? 'url' : 'file';
    }
}
