<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $courseId = $this->route('course');

        return [
            'instructor_id' => ['sometimes', 'integer', 'exists:instructors,id'],
            'title'         => ['sometimes', 'string', 'max:255'],
            'slug'          => ['sometimes', 'string', 'max:255', "unique:courses,slug,{$courseId}", 'regex:/^[a-z0-9\-]+$/'],
            'description'   => ['nullable', 'string'],
            'price'         => ['sometimes', 'numeric', 'min:0', 'max:99999.99'],
            'is_published'  => ['sometimes', 'boolean'],
        ];
    }
}
