<?php

namespace App\Http\Requests;

use App\Models\Post;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostFormRequest extends FormRequest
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
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:255'],
            // Post URLs are /tutorial/{category}/{post}, so a slug must be
            // unique inside its category.
            'slug' => [
                'required', 'string', 'max:255',
                Rule::unique('posts', 'slug')
                    ->where('category_id', $this->input('category_id'))
                    ->ignore($this->route('post_id')),
            ],
            'description' => ['required', 'string'],
            'yt_iframe' => [
                'nullable', 'string', 'max:1000',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (Post::youtubeId($value) === null) {
                        $fail('The video must be a YouTube link or YouTube embed code.');
                    }
                },
            ],
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keyword' => ['nullable', 'string'],
            'status' => ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Another post in this category already uses this slug.',
            'category_id.exists' => 'Please choose an existing category.',
        ];
    }
}
