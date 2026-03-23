<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\InstructorReviewDTO;
use App\Models\InstructorReview;
use App\Repositories\Contracts\InstructorReviewRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

final class InstructorReviewService
{
    public function __construct(
        private readonly InstructorReviewRepositoryInterface $reviewRepository,
    ) {}

    /** @return LengthAwarePaginator<int, InstructorReview> */
    public function listForInstructor(int $instructorId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->reviewRepository->paginateByInstructor($instructorId, $perPage);
    }

    public function averageForInstructor(int $instructorId): float
    {
        return $this->reviewRepository->averageRatingForInstructor($instructorId);
    }

    public function countForInstructor(int $instructorId): int
    {
        return $this->reviewRepository->countForInstructor($instructorId);
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): InstructorReview
    {
        /** @var array{user_id: int|string, instructor_id: int|string, rating: int|string, comment?: string|null} $data */
        $dto = InstructorReviewDTO::fromArray($data);

        return $this->reviewRepository->create($dto);
    }
}
