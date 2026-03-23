<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInstructorReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $instructorId = (int) $this->route('instructor');

        return [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('instructor_reviews', 'user_id')
                    ->where(fn ($query) => $query->where('instructor_id', $instructorId)),
            ],
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
