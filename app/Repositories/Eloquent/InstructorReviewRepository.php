<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTOs\InstructorReviewDTO;
use App\Models\InstructorReview;
use App\Repositories\Contracts\InstructorReviewRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

final class InstructorReviewRepository implements InstructorReviewRepositoryInterface
{
    public function __construct(private readonly InstructorReview $model) {}

    public function findById(int $id): ?InstructorReview
    {
        return $this->model->find($id);
    }

    /** @return LengthAwarePaginator<int, InstructorReview> */
    public function paginateByInstructor(int $instructorId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->where('instructor_id', $instructorId)
            ->latest()
            ->paginate($perPage);
    }

    public function create(InstructorReviewDTO $dto): InstructorReview
    {
        return $this->model->create($dto->toArray());
    }

    public function averageRatingForInstructor(int $instructorId): float
    {
        $avg = $this->model
            ->where('instructor_id', $instructorId)
            ->avg('rating');

        return round((float) $avg, 2);
    }

    public function countForInstructor(int $instructorId): int
    {
        return $this->model
            ->where('instructor_id', $instructorId)
            ->count();
    }
}
