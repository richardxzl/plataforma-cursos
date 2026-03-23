<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InstructorResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'email'          => $this->email,
            'bio'            => $this->bio,
            'avatar_url'     => $this->avatar_url,
            'courses_count'  => $this->whenCounted('courses'),
            'average_rating' => $this->reviews_avg_rating !== null
                ? round((float) $this->reviews_avg_rating, 2)
                : 0.0,
            'created_at'     => $this->created_at?->toISOString(),
        ];
    }
}
