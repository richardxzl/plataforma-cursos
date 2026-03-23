<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTOs\CourseReviewDTO;
use App\Models\CourseReview;
use App\Repositories\Contracts\CourseReviewRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

final class CourseReviewRepository implements CourseReviewRepositoryInterface
{
    public function __construct(private readonly CourseReview $model) {}

    public function findById(int $id): ?CourseReview
    {
        return $this->model->find($id);
    }

    /** @return LengthAwarePaginator<int, CourseReview> */
    public function paginateByCourse(int $courseId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->where('course_id', $courseId)
            ->latest()
            ->paginate($perPage);
    }

    public function create(CourseReviewDTO $dto): CourseReview
    {
        return $this->model->create($dto->toArray());
    }

    public function averageRatingForCourse(int $courseId): float
    {
        $avg = $this->model
            ->where('course_id', $courseId)
            ->avg('rating');

        return round((float) $avg, 2);
    }

    public function countForCourse(int $courseId): int
    {
        return $this->model->where('course_id', $courseId)->count();
    }

    public function averageRatingForInstructorCourses(int $instructorId): float
    {
        $avg = $this->model
            ->whereHas('course', static fn ($query) => $query->where('instructor_id', $instructorId))
            ->avg('rating');

        return round((float) $avg, 2);
    }

    public function countForInstructorCourses(int $instructorId): int
    {
        return $this->model
            ->whereHas('course', static fn ($query) => $query->where('instructor_id', $instructorId))
            ->count();
    }
}
