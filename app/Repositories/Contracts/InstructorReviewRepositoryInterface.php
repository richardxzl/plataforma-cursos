<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTOs\InstructorReviewDTO;
use App\Models\InstructorReview;
use Illuminate\Pagination\LengthAwarePaginator;

interface InstructorReviewRepositoryInterface
{
    public function findById(int $id): ?InstructorReview;

    /** @return LengthAwarePaginator<int, InstructorReview> */
    public function paginateByInstructor(int $instructorId, int $perPage = 15): LengthAwarePaginator;

    public function create(InstructorReviewDTO $dto): InstructorReview;

    public function averageRatingForInstructor(int $instructorId): float;

    public function countForInstructor(int $instructorId): int;
}
