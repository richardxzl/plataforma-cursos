<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'course_id'        => ['sometimes', 'integer', 'exists:courses,id'],
            'title'            => ['sometimes', 'string', 'max:255'],
            'order'            => ['sometimes', 'integer', 'min:0'],
            'description'      => ['nullable', 'string'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
