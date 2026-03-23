<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInstructorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $instructorId = $this->route('instructor');

        return [
            'name'       => ['sometimes', 'string', 'max:255'],
            'email'      => ['sometimes', 'email', "unique:instructors,email,{$instructorId}"],
            'bio'        => ['nullable', 'string'],
            'avatar_url' => ['nullable', 'url', 'max:2048'],
        ];
    }
}
