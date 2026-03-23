<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'instructor_id' => ['required', 'integer', 'exists:instructors,id'],
            'title'         => ['required', 'string', 'max:255'],
            'slug'          => ['nullable', 'string', 'max:255', 'unique:courses,slug', 'regex:/^[a-z0-9\-]+$/'],
            'description'   => ['nullable', 'string'],
            'price'         => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'is_published'  => ['nullable', 'boolean'],
        ];
    }
}
