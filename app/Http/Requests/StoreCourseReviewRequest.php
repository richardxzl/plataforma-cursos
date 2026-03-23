<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $courseId = (int) $this->route('course');

        return [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('course_reviews', 'user_id')
                    ->where(fn ($query) => $query->where('course_id', $courseId)),
            ],
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @param string|null $key
     * @param mixed $default
     * @return array{user_id: int, rating: int, comment: string|null}
     */
    public function validated($key = null, $default = null): array
    {
        /** @var array{user_id: int, rating: int, comment: string|null} */
        return parent::validated($key, $default);
    }
}
