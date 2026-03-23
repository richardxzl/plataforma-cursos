<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'course_id'        => $this->course_id,
            'title'            => $this->title,
            'description'      => $this->description,
            'order'            => $this->order,
            'duration_seconds' => $this->duration_seconds,
            'video'            => new VideoResource($this->whenLoaded('video')),
            'created_at'       => $this->created_at?->toISOString(),
        ];
    }
}
