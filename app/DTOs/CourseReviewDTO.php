<?php

declare(strict_types=1);

namespace App\DTOs;

final class CourseReviewDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly int $courseId,
        public readonly int $rating,
        public readonly ?string $comment = null,
    ) {}

    /**
     * @param array{
     *     user_id: int|string,
     *     course_id: int|string,
     *     rating: int|string,
     *     comment?: string|null
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            userId: (int) $data['user_id'],
            courseId: (int) $data['course_id'],
            rating: (int) $data['rating'],
            comment: isset($data['comment']) ? (string) $data['comment'] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'user_id'   => $this->userId,
            'course_id' => $this->courseId,
            'rating'    => $this->rating,
            'comment'   => $this->comment,
        ];
    }
}
