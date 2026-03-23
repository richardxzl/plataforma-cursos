<?php

declare(strict_types=1);

namespace App\DTOs;

final class LessonDTO
{
    public function __construct(
        public readonly int $courseId,
        public readonly string $title,
        public readonly int $order,
        public readonly ?string $description = null,
        public readonly ?int $durationSeconds = null,
    ) {}

    /**
     * @param array{
     *     course_id: int|string,
     *     title: string,
     *     order: int|string,
     *     description?: string|null,
     *     duration_seconds?: int|string|null
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            courseId: (int) $data['course_id'],
            title: $data['title'],
            order: (int) $data['order'],
            description: isset($data['description']) ? (string) $data['description'] : null,
            durationSeconds: isset($data['duration_seconds']) ? (int) $data['duration_seconds'] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'course_id'        => $this->courseId,
            'title'            => $this->title,
            'order'            => $this->order,
            'description'      => $this->description,
            'duration_seconds' => $this->durationSeconds,
        ];
    }
}
