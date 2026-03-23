<?php

declare(strict_types=1);

namespace App\DTOs;

final class InstructorReviewDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly int $instructorId,
        public readonly int $rating,
        public readonly ?string $comment = null,
    ) {}

    /**
     * @param array{
     *     user_id: int|string,
     *     instructor_id: int|string,
     *     rating: int|string,
     *     comment?: string|null
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            userId: (int) $data['user_id'],
            instructorId: (int) $data['instructor_id'],
            rating: (int) $data['rating'],
            comment: isset($data['comment']) ? (string) $data['comment'] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'user_id'       => $this->userId,
            'instructor_id' => $this->instructorId,
            'rating'        => $this->rating,
            'comment'       => $this->comment,
        ];
    }
}
