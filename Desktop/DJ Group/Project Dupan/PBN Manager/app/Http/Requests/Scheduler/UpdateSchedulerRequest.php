<?php

namespace App\Http\Requests\Scheduler;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchedulerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->scheduler->isIdle();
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
            'quota' => 'required|integer|min:1',
            'website_ids' => 'required|array|min:1',
            'website_ids.*' => 'required|exists:websites,id',
            'post_id' => 'required',
            'delete_after' => 'boolean',
            'post_status' => 'required'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'post_id' => 'Post',
            'website_ids' => 'Websites'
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
        
        // Pastikan website_ids adalah array
        $websiteIds = $data['website_ids'] ?? [];
        if (!is_array($websiteIds)) {
            $websiteIds = [$websiteIds];
        }

        return array_merge($data, [
            'website_ids' => $websiteIds
        ]);
    }
}
