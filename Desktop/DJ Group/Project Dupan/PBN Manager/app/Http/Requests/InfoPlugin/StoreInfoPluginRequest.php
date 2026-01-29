<?php

namespace App\Http\Requests\InfoPlugin;

use Illuminate\Foundation\Http\FormRequest;

class StoreInfoPluginRequest extends FormRequest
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
            'name' => 'required',
            'plugin' => 'file',
            'slug' => 'required',
            'author' => 'required',
            'author_profile' => 'required',
            'version' => 'required',
            'requires' => 'required',
            'tested' => 'required',
            'requires_php' => 'required',
            'last_updated' => 'required',
            'sections.description' => 'required',
            'sections.installation' => 'required',
            'sections.changelog' => 'required',
            'banners.low' => 'image|nullable',
            'banners.high' => 'image|nullable',
        ];
    }
}
