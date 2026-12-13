<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalise the slug before validating, so the unique check compares
     * the same value that will be stored.
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug($this->input('slug'))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'slug' => [
                'required', 'string', 'max:200',
                Rule::unique('categories', 'slug')->ignore($this->route('category_id')),
            ],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'meta_title' => ['required', 'string', 'max:200'],
            'meta_description' => ['required', 'string'],
            'meta_keyword' => ['required', 'string'],
            'navbar_status' => ['nullable'],
            'status' => ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Another category already uses this slug.',
        ];
    }
}
