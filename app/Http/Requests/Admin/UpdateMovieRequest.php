<?php

namespace App\Http\Requests\Admin;

use App\Enums\MovieStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class UpdateMovieRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(MovieStatus::class)],
            'title' => ['required', 'array'],
            'title.uk' => ['required', 'string', 'max:255'],
            'title.en' => ['required', 'string', 'max:255'],
            'description' => ['required', 'array'],
            'description.uk' => ['required', 'string'],
            'description.en' => ['required', 'string'],
            'youtube_trailer_id' => ['nullable', 'string', 'max:100'],
            'release_year' => ['required', 'integer', 'min:1888', 'max:' . (date('Y') + 1)],
            'start_datetime' => ['nullable', 'date'],
            'end_datetime' => ['nullable', 'date', 'after_or_equal:start_datetime'],
            'poster' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // 'sometimes'
            'screenshots' => ['nullable', 'array'],
            'screenshots.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'cast' => ['nullable', 'array'],
            'cast.*.person_id' => ['nullable', 'integer', 'exists:persons,id'],
            'cast.*.role_type' => ['nullable', 'string', 'max:100'],
        ];
    }
}
