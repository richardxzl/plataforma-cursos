<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InstructorReviewResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'user_id'       => $this->user_id,
            'instructor_id' => $this->instructor_id,
            'rating'        => $this->rating,
            'comment'       => $this->comment,
            'created_at'    => $this->created_at?->toISOString(),
        ];
    }
}
